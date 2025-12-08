<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicationRequest;
use App\Models\Application;
use App\Models\State;
use App\Services\ApplicationService;
use App\Services\DocumentService;
use App\Services\NotificationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ApplicationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ApplicationService $applicationService,
        protected DocumentService $documentService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Display a listing of the customer's applications.
     */
    public function index(): View
    {
        $applications = $this->applicationService->getCustomerApplications(Auth::user());

        return view('customer.applications.index', [
            'applications' => $applications,
        ]);
    }

    /**
     * Show the form for creating a new application.
     */
    public function create(): View
    {
        $states = State::where('is_active', true)->orderBy('name')->get();
        
        return view('customer.applications.create', [
            'states' => $states,
        ]);
    }

    /**
     * Store a newly created application.
     */
    public function store(ApplicationRequest $request): RedirectResponse
    {
        $application = $this->applicationService->createApplication(
            $request->validated(),
            Auth::user()
        );

        // Handle document uploads if any
        if ($request->hasFile('documents')) {
            $this->handleDocumentUploads($request, $application);
        }

        return redirect()
            ->route('customer.applications.show', $application)
            ->with('success', 'Application created successfully!');
    }

    /**
     * Handle document uploads during application creation.
     */
    protected function handleDocumentUploads(Request $request, Application $application): void
    {
        $documentMappings = [
            'vehicle_rc' => ['category' => 'vehicle_rc', 'label' => null],
            'insurance' => ['category' => 'insurance', 'label' => null],
            'pucc' => ['category' => 'pucc', 'label' => null],
            'aadhar' => ['category' => 'aadhar', 'label' => null],
            'owner_photo' => ['category' => 'owner_photo', 'label' => null],
            'driver_photo' => ['category' => 'driver_photo', 'label' => null],
            'tax_receipt' => ['category' => 'tax_receipt', 'label' => null],
            'chassis_video' => ['category' => 'chassis_video', 'label' => null],
            'vehicle_photo_front' => ['category' => 'vehicle_photo', 'label' => 'front'],
            'vehicle_photo_back' => ['category' => 'vehicle_photo', 'label' => 'back'],
            'vehicle_photo_left' => ['category' => 'vehicle_photo', 'label' => 'left_side'],
            'vehicle_photo_right' => ['category' => 'vehicle_photo', 'label' => 'right_side'],
        ];

        foreach ($documentMappings as $inputName => $mapping) {
            if ($request->hasFile("documents.{$inputName}")) {
                $file = $request->file("documents.{$inputName}");
                $this->documentService->uploadDocument(
                    $application,
                    $file,
                    $mapping['category'],
                    $mapping['label']
                );
            }
        }
    }

    /**
     * Display the specified application.
     */
    public function show(Application $application): View
    {
        $this->authorize('view', $application);

        $application->load(['vehicleDetail', 'documents', 'statusHistory.changedBy']);

        $documentsByCategory = $this->documentService->getDocumentsByCategory($application);
        $completionPercentage = $this->applicationService->calculateCompletionPercentage($application);

        return view('customer.applications.show', [
            'application' => $application,
            'documentsByCategory' => $documentsByCategory,
            'completionPercentage' => $completionPercentage,
        ]);
    }

    /**
     * Show the form for editing the specified application.
     */
    public function edit(Application $application): View|RedirectResponse
    {
        $this->authorize('update', $application);

        if (!$application->canBeEdited()) {
            return redirect()
                ->route('customer.applications.show', $application)
                ->with('error', 'This application cannot be edited.');
        }

        $application->load(['vehicleDetail', 'documents']);
        $documentsByCategory = $this->documentService->getDocumentsByCategory($application);
        $states = State::where('is_active', true)->orderBy('name')->get();

        return view('customer.applications.edit', [
            'application' => $application,
            'documentsByCategory' => $documentsByCategory,
            'states' => $states,
        ]);
    }

    /**
     * Update the specified application.
     */
    public function update(ApplicationRequest $request, Application $application): RedirectResponse
    {
        $this->authorize('update', $application);

        if (!$application->canBeEdited()) {
            return redirect()
                ->route('customer.applications.show', $application)
                ->with('error', 'This application cannot be edited.');
        }

        $this->applicationService->updateApplication($application, $request->validated());

        // Handle document uploads if any
        if ($request->hasFile('documents')) {
            $this->handleDocumentUploads($request, $application);
        }

        return redirect()
            ->route('customer.applications.show', $application)
            ->with('success', 'Application updated successfully!');
    }

    /**
     * Submit the application for review.
     */
    public function submit(Application $application): RedirectResponse
    {
        $this->authorize('update', $application);

        if (!$application->canBeSubmitted()) {
            return redirect()
                ->route('customer.applications.show', $application)
                ->with('error', 'This application cannot be submitted.');
        }

        try {
            $this->applicationService->submitApplication($application);

            return redirect()
                ->route('customer.applications.show', $application)
                ->with('success', 'Application submitted successfully! It is now under review.');
        } catch (\Exception $e) {
            return redirect()
                ->route('customer.applications.show', $application)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Download application details as PDF.
     */
    public function download(Application $application): Response
    {
        $user = Auth::user();
        
        // Verify the application is linked to this customer's email
        if ($application->vehicleDetail?->email !== $user->email) {
            abort(403, 'Unauthorized access.');
        }

        // Only allow download for completed applications
        if ($application->status !== Application::STATUS_COMPLETED) {
            return redirect()
                ->route('customer.dashboard')
                ->with('error', 'Only completed applications can be downloaded.');
        }

        $application->load(['vehicleDetail', 'documents']);

        $html = view('customer.applications.download', [
            'application' => $application,
        ])->render();

        $filename = 'Application_' . $application->reference_number . '.html';

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
