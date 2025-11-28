<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicationRequest;
use App\Models\Application;
use App\Services\ApplicationService;
use App\Services\DocumentService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ApplicationController extends Controller
{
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
        return view('customer.applications.create');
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

        return redirect()
            ->route('customer.applications.edit', $application)
            ->with('success', 'Application created successfully. You can continue filling in the details.');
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
    public function edit(Application $application): View
    {
        $this->authorize('update', $application);

        if (!$application->canBeEdited()) {
            return redirect()
                ->route('customer.applications.show', $application)
                ->with('error', 'This application cannot be edited.');
        }

        $application->load(['vehicleDetail', 'documents']);

        $documentsByCategory = $this->documentService->getDocumentsByCategory($application);
        $completionPercentage = $this->applicationService->calculateCompletionPercentage($application);
        $vehiclePhotoValidation = $this->documentService->validateVehiclePhotos($application);

        return view('customer.applications.edit', [
            'application' => $application,
            'documentsByCategory' => $documentsByCategory,
            'completionPercentage' => $completionPercentage,
            'vehiclePhotoValidation' => $vehiclePhotoValidation,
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

        return redirect()
            ->route('customer.applications.edit', $application)
            ->with('success', 'Application updated successfully.');
    }

    /**
     * Save application as draft (AJAX).
     */
    public function saveDraft(Request $request, ?Application $application = null): JsonResponse
    {
        if ($application) {
            $this->authorize('update', $application);

            if (!$application->canBeEdited()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This application cannot be edited.',
                ], 422);
            }

            $application = $this->applicationService->saveDraft($application, $request->all());
        } else {
            $application = $this->applicationService->createApplication(
                $request->all(),
                Auth::user()
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Draft saved successfully.',
            'application_id' => $application->id,
            'updated_at' => $application->updated_at->format('M j, Y g:i A'),
            'completion_percentage' => $this->applicationService->calculateCompletionPercentage($application),
        ]);
    }

    /**
     * Submit the application for review.
     */
    public function submit(Application $application): RedirectResponse
    {
        $this->authorize('update', $application);

        try {
            $this->applicationService->submitApplication($application);
            $this->notificationService->sendSubmissionConfirmation($application);

            return redirect()
                ->route('customer.applications.show', $application)
                ->with('success', 'Application submitted successfully! You will receive a confirmation email shortly.');
        } catch (\Exception $e) {
            return redirect()
                ->route('customer.applications.edit', $application)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified application (draft only).
     */
    public function destroy(Application $application): RedirectResponse
    {
        $this->authorize('delete', $application);

        if (!$application->isDraft()) {
            return redirect()
                ->route('customer.applications.index')
                ->with('error', 'Only draft applications can be deleted.');
        }

        $application->delete();

        return redirect()
            ->route('customer.applications.index')
            ->with('success', 'Application deleted successfully.');
    }
}
