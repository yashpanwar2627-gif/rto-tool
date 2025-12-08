<?php

namespace App\Http\Controllers\Processor;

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

class ApplicationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ApplicationService $applicationService,
        protected DocumentService $documentService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Display a listing of applications.
     */
    public function index(Request $request): View
    {
        $query = Application::where('customer_id', Auth::id())
            ->with('vehicleDetail')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->paginate(15);

        return view('processor.applications.index', [
            'applications' => $applications,
            'currentStatus' => $request->status,
        ]);
    }

    /**
     * Show the form for creating a new application.
     */
    public function create(): View
    {
        $states = State::where('is_active', true)->orderBy('name')->get();
        
        return view('processor.applications.create', [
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

        if ($request->hasFile('documents')) {
            $this->handleDocumentUploads($request, $application);
        }

        return redirect()
            ->route('processor.applications.show', $application)
            ->with('success', 'Application created successfully!');
    }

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
            'fitness_certificate' => ['category' => 'fitness_certificate', 'label' => null],
            'gps_certificate' => ['category' => 'gps_certificate', 'label' => null],
            'speed_control_certificate' => ['category' => 'speed_control_certificate', 'label' => null],
            'old_fitness_certificate' => ['category' => 'old_fitness_certificate', 'label' => null],
            'chassis_photo' => ['category' => 'chassis_photo', 'label' => null],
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

    public function show(Application $application): View
    {
        $application->load(['vehicleDetail', 'documents', 'statusHistory.changedBy']);
        $documentsByCategory = $this->documentService->getDocumentsByCategory($application);
        $completionPercentage = $this->applicationService->calculateCompletionPercentage($application);

        return view('processor.applications.show', [
            'application' => $application,
            'documentsByCategory' => $documentsByCategory,
            'completionPercentage' => $completionPercentage,
        ]);
    }

    public function edit(Application $application): View|RedirectResponse
    {
        if (!$application->canBeEdited()) {
            return redirect()
                ->route('processor.applications.show', $application)
                ->with('error', 'This application cannot be edited.');
        }

        $application->load(['vehicleDetail', 'documents']);
        $documentsByCategory = $this->documentService->getDocumentsByCategory($application);
        $states = State::where('is_active', true)->orderBy('name')->get();

        return view('processor.applications.edit', [
            'application' => $application,
            'documentsByCategory' => $documentsByCategory,
            'states' => $states,
        ]);
    }

    public function update(ApplicationRequest $request, Application $application): RedirectResponse
    {
        if (!$application->canBeEdited()) {
            return redirect()
                ->route('processor.applications.show', $application)
                ->with('error', 'This application cannot be edited.');
        }

        $this->applicationService->updateApplication($application, $request->validated());

        if ($request->hasFile('documents')) {
            $this->handleDocumentUploads($request, $application);
        }

        return redirect()
            ->route('processor.applications.show', $application)
            ->with('success', 'Application updated successfully!');
    }

    public function submit(Application $application): RedirectResponse
    {
        if (!$application->canBeSubmitted()) {
            return redirect()
                ->route('processor.applications.show', $application)
                ->with('error', 'This application cannot be submitted.');
        }

        try {
            $this->applicationService->submitApplication($application);

            return redirect()
                ->route('processor.applications.show', $application)
                ->with('success', 'Application submitted successfully!');
        } catch (\Exception $e) {
            return redirect()
                ->route('processor.applications.show', $application)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Assign application to an accessories manager.
     */
    public function assignToAccessories(Request $request, Application $application): RedirectResponse
    {
        $request->validate([
            'accessories_manager_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        
        // Verify the selected user is an accessories manager in the same district
        $accessoriesManager = \App\Models\User::where('id', $request->accessories_manager_id)
            ->where('role', \App\Models\User::ROLE_ACCESSORIES_MANAGER)
            ->where('district_id', $user->district_id)
            ->first();

        if (!$accessoriesManager) {
            return back()->with('error', 'Invalid accessories manager selected.');
        }

        $oldStatus = $application->status;
        
        $application->update([
            'assigned_accessories_manager_id' => $accessoriesManager->id,
            'status' => Application::STATUS_UNDER_REVIEW,
        ]);

        // Add status history
        $application->statusHistory()->create([
            'from_status' => $oldStatus,
            'to_status' => Application::STATUS_UNDER_REVIEW,
            'notes' => "Assigned to Accessories Manager: {$accessoriesManager->name}",
            'changed_by' => $user->id,
        ]);

        return back()->with('success', "Application assigned to {$accessoriesManager->name} successfully.");
    }
}
