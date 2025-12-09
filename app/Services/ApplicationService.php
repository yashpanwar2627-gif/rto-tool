<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationStatusHistory;
use App\Models\User;
use App\Models\VehicleDetail;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicationService
{
    protected DocumentService $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    /**
     * Create a new application for a customer.
     *
     * @param array $data
     * @param User $customer
     * @return Application
     */
    public function createApplication(array $data, User $customer): Application
    {
        return DB::transaction(function () use ($data, $customer) {
            // Create the application
            $applicationData = [
                'customer_id' => $customer->id,
                'reference_number' => $this->generateReferenceNumber(),
                'status' => Application::STATUS_DRAFT,
            ];

            // If the user is a document processor, assign them to the application
            if ($customer->role === User::ROLE_DOCUMENT_PROCESSOR) {
                $applicationData['assigned_to'] = $customer->id;
            }

            $application = Application::create($applicationData);

            // Create vehicle details
            $this->createOrUpdateVehicleDetails($application, $data);

            // Record initial status
            $this->recordStatusChange($application, null, Application::STATUS_DRAFT, $customer->id);

            return $application->fresh(['vehicleDetail']);
        });
    }

    /**
     * Update an existing application.
     *
     * @param Application $application
     * @param array $data
     * @return Application
     */
    public function updateApplication(Application $application, array $data): Application
    {
        return DB::transaction(function () use ($application, $data) {
            $this->createOrUpdateVehicleDetails($application, $data);
            $application->touch();
            return $application->fresh(['vehicleDetail']);
        });
    }

    /**
     * Save application as draft.
     *
     * @param Application $application
     * @param array $data
     * @return Application
     */
    public function saveDraft(Application $application, array $data): Application
    {
        return $this->updateApplication($application, $data);
    }

    /**
     * Get all applications for a customer.
     *
     * @param User $customer
     * @return Collection
     */
    public function getCustomerApplications(User $customer): Collection
    {
        return Application::where('customer_id', $customer->id)
            ->with(['vehicleDetail'])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    /**
     * Get application summary counts for dashboard.
     *
     * @param User $customer
     * @return array
     */
    public function getApplicationSummary(User $customer): array
    {
        $applications = Application::where('customer_id', $customer->id)->get();

        return [
            'total' => $applications->count(),
            'pending' => $applications->whereIn('status', [
                Application::STATUS_DRAFT,
                Application::STATUS_SUBMITTED,
                Application::STATUS_UNDER_REVIEW,
            ])->count(),
            'completed' => $applications->where('status', Application::STATUS_COMPLETED)->count(),
            'rejected' => $applications->where('status', Application::STATUS_REJECTED)->count(),
        ];
    }

    /**
     * Calculate completion percentage for an application.
     *
     * @param Application $application
     * @return int
     */
    public function calculateCompletionPercentage(Application $application): int
    {
        $requiredFields = VehicleDetail::getRequiredFields();
        $totalRequired = count($requiredFields);

        if ($totalRequired === 0) {
            return 100;
        }

        $vehicleDetail = $application->vehicleDetail;
        if (!$vehicleDetail) {
            return 0;
        }

        $filledCount = 0;
        foreach ($requiredFields as $field) {
            if (!empty($vehicleDetail->$field)) {
                $filledCount++;
            }
        }

        // Also check for required documents
        $requiredDocuments = [
            ApplicationDocument::CATEGORY_VEHICLE_RC,
            ApplicationDocument::CATEGORY_INSURANCE,
            ApplicationDocument::CATEGORY_PUCC,
            ApplicationDocument::CATEGORY_AADHAR,
            ApplicationDocument::CATEGORY_OWNER_PHOTO,
        ];

        $totalRequired += count($requiredDocuments) + 4; // +4 for vehicle photos

        $existingDocCategories = $application->documents()
            ->whereNull('parent_document_id')
            ->pluck('category')
            ->unique()
            ->toArray();

        foreach ($requiredDocuments as $category) {
            if (in_array($category, $existingDocCategories)) {
                $filledCount++;
            }
        }

        // Check vehicle photos
        $vehiclePhotoValidation = $this->documentService->validateVehiclePhotos($application);
        $vehiclePhotoCount = 4 - count($vehiclePhotoValidation['missing']);
        $filledCount += $vehiclePhotoCount;

        return (int) round(($filledCount / $totalRequired) * 100);
    }

    /**
     * Validate application for submission.
     *
     * @param Application $application
     * @return array List of missing items
     */
    public function validateForSubmission(Application $application): array
    {
        $missing = [];

        // Check required vehicle detail fields
        $requiredFields = VehicleDetail::getRequiredFields();
        $vehicleDetail = $application->vehicleDetail;

        if (!$vehicleDetail) {
            return ['Vehicle details not found'];
        }

        foreach ($requiredFields as $field) {
            if (empty($vehicleDetail->$field)) {
                $missing[] = $this->formatFieldName($field);
            }
        }

        // Check required documents
        $requiredDocuments = [
            ApplicationDocument::CATEGORY_VEHICLE_RC => 'Vehicle RC Document',
            ApplicationDocument::CATEGORY_INSURANCE => 'Insurance Document',
            ApplicationDocument::CATEGORY_PUCC => 'PUCC Document',
            ApplicationDocument::CATEGORY_AADHAR => 'Aadhar Card',
            ApplicationDocument::CATEGORY_OWNER_PHOTO => 'Owner Photo',
        ];

        $existingDocCategories = $application->documents()
            ->whereNull('parent_document_id')
            ->pluck('category')
            ->unique()
            ->toArray();

        foreach ($requiredDocuments as $category => $label) {
            if (!in_array($category, $existingDocCategories)) {
                $missing[] = $label;
            }
        }

        // Check vehicle photos
        $vehiclePhotoValidation = $this->documentService->validateVehiclePhotos($application);
        if (!$vehiclePhotoValidation['valid']) {
            foreach ($vehiclePhotoValidation['missing'] as $label) {
                $missing[] = 'Vehicle Photo (' . ucfirst(str_replace('_', ' ', $label)) . ')';
            }
        }

        return $missing;
    }

    /**
     * Submit an application for review.
     *
     * @param Application $application
     * @return Application
     * @throws \Exception
     */
    public function submitApplication(Application $application): Application
    {
        if (!$application->canBeSubmitted()) {
            throw new \Exception('Application cannot be submitted in its current state.');
        }

        $missing = $this->validateForSubmission($application);
        if (!empty($missing)) {
            throw new \Exception('Application is incomplete. Missing: ' . implode(', ', $missing));
        }

        return DB::transaction(function () use ($application) {
            $oldStatus = $application->status;

            $application->update([
                'status' => Application::STATUS_SUBMITTED,
                'submitted_at' => now(),
            ]);

            // Update all pending documents to uploaded status
            $application->documents()
                ->where('status', ApplicationDocument::STATUS_PENDING)
                ->update(['status' => ApplicationDocument::STATUS_UPLOADED]);

            $this->recordStatusChange(
                $application,
                $oldStatus,
                Application::STATUS_SUBMITTED,
                $application->customer_id
            );

            return $application->fresh();
        });
    }

    /**
     * Change application status.
     *
     * @param Application $application
     * @param string $status
     * @param string|null $notes
     * @param int|null $changedBy
     * @return Application
     */
    public function changeStatus(
        Application $application,
        string $status,
        ?string $notes = null,
        ?int $changedBy = null
    ): Application {
        return DB::transaction(function () use ($application, $status, $notes, $changedBy) {
            $oldStatus = $application->status;

            $updateData = ['status' => $status];
            if ($status === Application::STATUS_COMPLETED) {
                $updateData['completed_at'] = now();
            }

            $application->update($updateData);

            $this->recordStatusChange($application, $oldStatus, $status, $changedBy, $notes);

            return $application->fresh();
        });
    }

    /**
     * Generate a unique reference number.
     *
     * @return string
     */
    protected function generateReferenceNumber(): string
    {
        $prefix = 'APP';
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(4));

        return "{$prefix}{$date}{$random}";
    }

    /**
     * Create or update vehicle details for an application.
     *
     * @param Application $application
     * @param array $data
     * @return VehicleDetail
     */
    protected function createOrUpdateVehicleDetails(Application $application, array $data): VehicleDetail
    {
        $vehicleDetailData = array_intersect_key($data, array_flip([
            'vehicle_rc', 'insurance_policy', 'insurance_expiry', 'pucc_number', 'pucc_expiry',
            'aadhar_number', 'owner_name', 'driver_name', 'co_owner_name', 'mobile_number',
            'email', 'location', 'city', 'state', 'vehicle_number', 'chassis_number', 'engine_number',
            'registration_form_number', 'tax_receipt_number', 'latitude', 'longitude',
        ]));

        // Convert vehicle_number to uppercase
        if (isset($vehicleDetailData['vehicle_number'])) {
            $vehicleDetailData['vehicle_number'] = strtoupper($vehicleDetailData['vehicle_number']);
        }

        return VehicleDetail::updateOrCreate(
            ['application_id' => $application->id],
            $vehicleDetailData
        );
    }

    /**
     * Record a status change in history.
     *
     * @param Application $application
     * @param string|null $fromStatus
     * @param string $toStatus
     * @param int|null $changedBy
     * @param string|null $notes
     * @return ApplicationStatusHistory
     */
    protected function recordStatusChange(
        Application $application,
        ?string $fromStatus,
        string $toStatus,
        ?int $changedBy = null,
        ?string $notes = null
    ): ApplicationStatusHistory {
        return ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'changed_by' => $changedBy,
            'notes' => $notes,
        ]);
    }

    /**
     * Format field name for display.
     *
     * @param string $field
     * @return string
     */
    protected function formatFieldName(string $field): string
    {
        return ucwords(str_replace('_', ' ', $field));
    }
}
