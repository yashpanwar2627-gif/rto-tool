<?php

namespace App\Http\Controllers\Accessories;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications in the accessories manager's district.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $district = $user->district;
        $districtName = $district ? $district->name : null;

        $query = Application::with(['customer', 'assignedProcessor', 'vehicleDetail'])
            ->whereHas('vehicleDetail', function ($q) use ($districtName) {
                $q->where('city', $districtName);
            });

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by assignment
        if ($request->filled('assignment')) {
            if ($request->assignment === 'assigned') {
                $query->whereNotNull('assigned_to');
            } elseif ($request->assignment === 'unassigned') {
                $query->whereNull('assigned_to');
            }
        }

        // Filter by processor
        if ($request->filled('processor_id')) {
            $query->where('assigned_to', $request->processor_id);
        }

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
                        $q->where('vehicle_number', 'like', "%{$search}%");
                    });
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        // Get processors in this district for filter dropdown
        $processors = User::where('district_id', $user->district_id)
            ->where('role', User::ROLE_DOCUMENT_PROCESSOR)
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        return view('accessories.applications.index', compact('applications', 'processors', 'district'));
    }

    /**
     * Display the specified application.
     */
    public function show(Application $application): View
    {
        $user = auth()->user();
        $district = $user->district;
        $districtName = $district ? $district->name : null;

        // Verify application belongs to this district
        if (!$application->vehicleDetail || $application->vehicleDetail->city !== $districtName) {
            abort(403, 'You do not have access to this application.');
        }

        $application->load(['customer', 'assignedProcessor', 'vehicleDetail', 'documents', 'statusHistory.changedBy']);

        // Get processors in this district for assignment
        $processors = User::where('district_id', $user->district_id)
            ->where('role', User::ROLE_DOCUMENT_PROCESSOR)
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        return view('accessories.applications.show', compact('application', 'processors', 'district'));
    }

    /**
     * Assign a processor to the application.
     */
    public function assign(Request $request, Application $application): RedirectResponse
    {
        $user = auth()->user();
        $district = $user->district;
        $districtName = $district ? $district->name : null;

        // Verify application belongs to this district
        if (!$application->vehicleDetail || $application->vehicleDetail->city !== $districtName) {
            abort(403, 'You do not have access to this application.');
        }

        $request->validate([
            'processor_id' => 'required|exists:users,id',
        ]);

        // Verify processor belongs to this district
        $processor = User::where('id', $request->processor_id)
            ->where('district_id', $user->district_id)
            ->where('role', User::ROLE_DOCUMENT_PROCESSOR)
            ->first();

        if (!$processor) {
            return back()->with('error', 'Invalid processor selected. Processor must be from your district.');
        }

        $oldProcessor = $application->assigned_to;
        $application->update(['assigned_to' => $processor->id]);

        // Add status history
        $note = $oldProcessor
            ? "Reassigned from {$application->assignedProcessor->name} to {$processor->name}"
            : "Assigned to {$processor->name}";

        $application->statusHistory()->create([
            'from_status' => $application->status,
            'to_status' => $application->status,
            'notes' => $note,
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', "Application assigned to {$processor->name} successfully.");
    }

    /**
     * Unassign processor from the application.
     */
    public function unassign(Application $application): RedirectResponse
    {
        $user = auth()->user();
        $district = $user->district;
        $districtName = $district ? $district->name : null;

        // Verify application belongs to this district
        if (!$application->vehicleDetail || $application->vehicleDetail->city !== $districtName) {
            abort(403, 'You do not have access to this application.');
        }

        $processorName = $application->assignedProcessor ? $application->assignedProcessor->name : 'Unknown';
        $application->update(['assigned_to' => null]);

        // Add status history
        $application->statusHistory()->create([
            'from_status' => $application->status,
            'to_status' => $application->status,
            'notes' => "Unassigned from {$processorName}",
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Processor unassigned from application successfully.');
    }
}
