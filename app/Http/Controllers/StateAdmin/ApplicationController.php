<?php

namespace App\Http\Controllers\StateAdmin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications in the state.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $state = $user->state;
        $stateName = $state ? $state->name : null;
        $stateId = $user->state_id;

        // Filter applications by vehicle's state (from vehicleDetail)
        $query = Application::with(['customer', 'vehicleDetail'])
            ->whereHas('vehicleDetail', function ($q) use ($stateName) {
                $q->where('state', $stateName);
            });

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('vehicleDetail', function ($q) use ($search) {
                      $q->where('vehicle_number', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('city')) {
            $query->whereHas('vehicleDetail', function ($q) use ($request) {
                $q->where('city', $request->city);
            });
        }

        $applications = $query->latest()->paginate(15);

        // Get statuses and counts for this state
        $statuses = ['draft', 'submitted', 'under_review', 'verified', 'completed', 'rejected'];
        
        $statusCounts = Application::whereHas('vehicleDetail', function ($q) use ($stateName) {
            $q->where('state', $stateName);
        })->selectRaw('status, count(*) as count')
          ->groupBy('status')
          ->pluck('count', 'status')
          ->toArray();

        // Get districts for this state
        $districts = District::where('state_id', $stateId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('state-admin.applications.index', compact('applications', 'statuses', 'statusCounts', 'districts'));
    }

    /**
     * Display the specified application.
     */
    public function show(Application $application): View
    {
        $this->authorizeApplicationAccess($application);

        $application->load(['customer', 'vehicleDetail', 'documents', 'statusHistory']);

        return view('state-admin.applications.show', compact('application'));
    }

    /**
     * Show the form for editing the specified application.
     */
    public function edit(Application $application): View
    {
        $this->authorizeApplicationAccess($application);

        $application->load(['customer', 'vehicleDetail', 'documents']);
        $statuses = Application::getStatuses();

        return view('state-admin.applications.edit', compact('application', 'statuses'));
    }

    /**
     * Update the specified application.
     */
    public function update(Request $request, Application $application)
    {
        $this->authorizeApplicationAccess($application);

        $validated = $request->validate([
            'status' => ['sometimes', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        if (isset($validated['status']) && $validated['status'] !== $application->status) {
            $application->addStatusHistory($validated['status'], $validated['notes'] ?? null);
            $application->status = $validated['status'];
        }

        $application->save();

        return redirect()->route('state-admin.applications.show', $application)
            ->with('success', 'Application updated successfully.');
    }

    /**
     * Reserve the application (set to under_review).
     */
    public function reserve(Application $application)
    {
        $this->authorizeApplicationAccess($application);

        if ($application->status !== 'completed') {
            $application->addStatusHistory('under_review', 'Reserved by State Admin');
            $application->status = 'under_review';
            $application->save();
        }

        return redirect()->back()->with('success', 'Application reserved successfully.');
    }

    /**
     * Confirm the application (set to completed).
     */
    public function confirm(Application $application)
    {
        $this->authorizeApplicationAccess($application);

        if ($application->status !== 'completed') {
            $application->addStatusHistory('completed', 'Confirmed by State Admin');
            $application->status = 'completed';
            $application->completed_at = now();
            $application->save();
        }

        return redirect()->back()->with('success', 'Application confirmed successfully.');
    }

    /**
     * Remove the specified application.
     */
    public function destroy(Application $application)
    {
        $this->authorizeApplicationAccess($application);

        $application->delete();

        return redirect()->route('state-admin.applications.index')
            ->with('success', 'Application deleted successfully.');
    }

    /**
     * Check if the current user can access the given application.
     */
    protected function authorizeApplicationAccess(Application $application): void
    {
        $user = auth()->user();
        $state = $user->state;
        $stateName = $state ? $state->name : null;

        // Check if application belongs to this state (by vehicle's state)
        $vehicleDetail = $application->vehicleDetail;
        $canAccess = $vehicleDetail && $vehicleDetail->state === $stateName;

        if (!$canAccess) {
            abort(403, 'You do not have permission to access this application.');
        }
    }
}
