<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\District;
use App\Models\State;
use App\Models\User;
use App\Services\ApplicationService;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService,
        protected DocumentService $documentService
    ) {}

    /**
     * Display a listing of all applications.
     */
    public function index(Request $request): View
    {
        $query = Application::with(['customer', 'vehicleDetail']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('vehicleDetail', function ($q) use ($search) {
                      $q->where('vehicle_number', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // State filter
        if ($request->filled('state')) {
            $query->whereHas('vehicleDetail', function ($q) use ($request) {
                $q->where('state', $request->state);
            });
        }

        // District/City filter
        if ($request->filled('city')) {
            $query->whereHas('vehicleDetail', function ($q) use ($request) {
                $q->where('city', $request->city);
            });
        }

        $applications = $query->latest()->paginate(15);
        $statuses = Application::getStatuses();
        $states = State::where('is_active', true)->orderBy('name')->get();
        $districts = District::where('is_active', true)->orderBy('name')->get();

        return view('admin.applications.index', compact('applications', 'statuses', 'states', 'districts'));
    }

    /**
     * Display the specified application.
     */
    public function show(Application $application): View
    {
        $application->load(['customer', 'vehicleDetail', 'documents', 'statusHistory.changedBy']);
        $documentsByCategory = $this->documentService->getDocumentsByCategory($application);

        return view('admin.applications.show', compact('application', 'documentsByCategory'));
    }

    /**
     * Show the form for editing the specified application.
     */
    public function edit(Application $application): View
    {
        $application->load(['customer', 'vehicleDetail', 'documents']);
        $documentsByCategory = $this->documentService->getDocumentsByCategory($application);
        $statuses = Application::getStatuses();
        $customers = User::where('role', User::ROLE_CUSTOMER)->get();

        return view('admin.applications.edit', compact('application', 'documentsByCategory', 'statuses', 'customers'));
    }

    /**
     * Update the specified application.
     */
    public function update(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_rc' => 'nullable|string|max:255',
            'vehicle_number' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|string|max:20',
            'chassis_number' => 'nullable|string|max:255',
            'engine_number' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:500',
            'insurance_policy' => 'nullable|string|max:255',
            'pucc_number' => 'nullable|string|max:255',
            'aadhar_number' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:255',
            'co_owner_name' => 'nullable|string|max:255',
        ]);

        $this->applicationService->updateApplication($application, $validated);

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Application updated successfully.');
    }

    /**
     * Update application status.
     */
    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', Application::getStatuses()),
            'notes' => 'nullable|string|max:500',
        ]);

        $this->applicationService->changeStatus(
            $application,
            $validated['status'],
            $validated['notes'] ?? null,
            auth()->id()
        );

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Application status updated successfully.');
    }

    /**
     * Delete the specified application.
     */
    public function destroy(Application $application): RedirectResponse
    {
        // Delete related records
        $application->documents()->delete();
        $application->statusHistory()->delete();
        $application->vehicleDetail()->delete();
        $application->delete();

        return redirect()->route('admin.applications.index')
            ->with('success', 'Application deleted successfully.');
    }

    /**
     * Reserve/hold an application (set to pending).
     */
    public function reserve(Request $request, Application $application): RedirectResponse
    {
        $notes = $request->input('notes', 'Application reserved by admin');
        
        $this->applicationService->changeStatus(
            $application,
            Application::STATUS_UNDER_REVIEW,
            $notes,
            auth()->id()
        );

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Application reserved successfully.');
    }

    /**
     * Confirm/complete an application.
     */
    public function confirm(Request $request, Application $application): RedirectResponse
    {
        $notes = $request->input('notes', 'Application confirmed by admin');
        
        $this->applicationService->changeStatus(
            $application,
            Application::STATUS_COMPLETED,
            $notes,
            auth()->id()
        );

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Application confirmed successfully.');
    }
}
