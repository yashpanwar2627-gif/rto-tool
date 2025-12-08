<?php

namespace App\Http\Controllers\Accessories;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationSectionAssignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications assigned to this accessories manager.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $district = $user->district;

        // Only show applications assigned to this accessories manager
        $query = Application::with(['customer', 'assignedProcessor', 'sectionManagers', 'assignedBillingManager', 'vehicleDetail'])
            ->where('assigned_accessories_manager_id', $user->id);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by section assignment
        if ($request->filled('section_assignment')) {
            if ($request->section_assignment === 'assigned') {
                $query->whereHas('sectionManagers');
            } elseif ($request->section_assignment === 'unassigned') {
                $query->whereDoesntHave('sectionManagers');
            }
        }

        // Filter by billing assignment
        if ($request->filled('billing_assignment')) {
            if ($request->billing_assignment === 'assigned') {
                $query->whereNotNull('assigned_billing_manager_id');
            } elseif ($request->billing_assignment === 'unassigned') {
                $query->whereNull('assigned_billing_manager_id');
            }
        }

        // Filter for pending section (not assigned to any section manager)
        if ($request->filled('pending_section')) {
            $query->whereNull('assigned_section_manager_id');
        }

        // Filter for pending billing (not assigned to billing manager)
        if ($request->filled('pending_billing')) {
            $query->whereNull('assigned_billing_manager_id');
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

        // Get section managers in this district for assignment
        $sectionManagers = User::where('district_id', $user->district_id)
            ->whereIn('role', User::getAccessorySectionRoles())
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        // Get billing managers in this district for assignment
        $billingManagers = User::where('district_id', $user->district_id)
            ->where('role', User::ROLE_BILLING_MANAGER)
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        return view('accessories.applications.index', compact('applications', 'sectionManagers', 'billingManagers', 'district'));
    }

    /**
     * Display the specified application.
     */
    public function show(Application $application): View
    {
        $user = auth()->user();
        $district = $user->district;

        // Verify application is assigned to this accessories manager
        if ($application->assigned_accessories_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        $application->load(['customer', 'assignedProcessor', 'sectionManagers', 'sectionAssignments.sectionManager', 'assignedBillingManager', 'vehicleDetail', 'documents', 'statusHistory.changedBy']);

        // Get section managers in this district for assignment
        $sectionManagers = User::where('district_id', $user->district_id)
            ->whereIn('role', User::getAccessorySectionRoles())
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        // Get billing managers in this district for assignment
        $billingManagers = User::where('district_id', $user->district_id)
            ->where('role', User::ROLE_BILLING_MANAGER)
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        // Get IDs of already assigned section managers
        $assignedSectionManagerIds = $application->sectionManagers->pluck('id')->toArray();

        return view('accessories.applications.show', compact('application', 'sectionManagers', 'billingManagers', 'district', 'assignedSectionManagerIds'));
    }

    /**
     * Assign multiple section managers to the application.
     */
    public function assignToSection(Request $request, Application $application): RedirectResponse
    {
        $user = auth()->user();

        // Verify application is assigned to this accessories manager
        if ($application->assigned_accessories_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        $request->validate([
            'section_manager_ids' => 'required|array|min:1',
            'section_manager_ids.*' => 'exists:users,id',
        ]);

        // Verify all section managers belong to this district and have section roles
        $sectionManagers = User::whereIn('id', $request->section_manager_ids)
            ->where('district_id', $user->district_id)
            ->whereIn('role', User::getAccessorySectionRoles())
            ->get();

        if ($sectionManagers->count() !== count($request->section_manager_ids)) {
            return back()->with('error', 'One or more invalid section managers selected.');
        }

        // Check if all 6 section roles are covered
        $requiredRoles = User::getAccessorySectionRoles();
        $selectedRoles = $sectionManagers->pluck('role')->unique()->toArray();
        $missingRoles = array_diff($requiredRoles, $selectedRoles);

        if (count($missingRoles) > 0) {
            $missingRoleNames = array_map(function ($role) {
                return ucwords(str_replace('_', ' ', str_replace('section_', '', $role)));
            }, $missingRoles);
            return back()->with('error', 'All 6 sections must be assigned. Missing: ' . implode(', ', $missingRoleNames));
        }

        $assignedNames = [];
        foreach ($sectionManagers as $sectionManager) {
            // Check if already assigned
            $existingAssignment = ApplicationSectionAssignment::where('application_id', $application->id)
                ->where('section_manager_id', $sectionManager->id)
                ->first();

            if (!$existingAssignment) {
                ApplicationSectionAssignment::create([
                    'application_id' => $application->id,
                    'section_manager_id' => $sectionManager->id,
                    'assigned_by' => $user->id,
                    'status' => ApplicationSectionAssignment::STATUS_PENDING,
                ]);
                $assignedNames[] = $sectionManager->name;
            }
        }

        if (count($assignedNames) > 0) {
            // Add status history
            $application->statusHistory()->create([
                'from_status' => $application->status,
                'to_status' => $application->status,
                'notes' => 'Assigned to Section Managers: ' . implode(', ', $assignedNames),
                'changed_by' => $user->id,
            ]);

            return back()->with('success', 'Application assigned to ' . implode(', ', $assignedNames) . ' successfully.');
        }

        return back()->with('info', 'Selected section managers are already assigned.');
    }

    /**
     * Assign to billing manager for payment processing.
     */
    public function assignToBilling(Request $request, Application $application): RedirectResponse
    {
        $user = auth()->user();

        // Verify application is assigned to this accessories manager
        if ($application->assigned_accessories_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        $request->validate([
            'billing_manager_id' => 'required|exists:users,id',
            'payment_amount' => 'nullable|numeric|min:0',
        ]);

        // Verify billing manager belongs to this district
        $billingManager = User::where('id', $request->billing_manager_id)
            ->where('district_id', $user->district_id)
            ->where('role', User::ROLE_BILLING_MANAGER)
            ->first();

        if (!$billingManager) {
            return back()->with('error', 'Invalid billing manager selected.');
        }

        $oldStatus = $application->status;

        $updateData = [
            'assigned_billing_manager_id' => $billingManager->id,
            'payment_status' => Application::PAYMENT_PENDING,
            'status' => Application::STATUS_VERIFIED,
        ];

        if ($request->filled('payment_amount')) {
            $updateData['payment_amount'] = $request->payment_amount;
        }

        $application->update($updateData);

        // Add status history
        $application->statusHistory()->create([
            'from_status' => $oldStatus,
            'to_status' => Application::STATUS_VERIFIED,
            'notes' => "Sent to Billing Manager: {$billingManager->name} for payment processing",
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', "Application sent to {$billingManager->name} for payment processing.");
    }

    /**
     * Unassign a specific section manager from the application.
     */
    public function unassignSection(Request $request, Application $application): RedirectResponse
    {
        $user = auth()->user();

        // Verify application is assigned to this accessories manager
        if ($application->assigned_accessories_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        $request->validate([
            'section_manager_id' => 'required|exists:users,id',
        ]);

        $assignment = ApplicationSectionAssignment::where('application_id', $application->id)
            ->where('section_manager_id', $request->section_manager_id)
            ->first();

        if (!$assignment) {
            return back()->with('error', 'Section manager is not assigned to this application.');
        }

        $sectionManagerName = $assignment->sectionManager->name ?? 'Unknown';
        $assignment->delete();

        // Add status history
        $application->statusHistory()->create([
            'from_status' => $application->status,
            'to_status' => $application->status,
            'notes' => "Unassigned from Section Manager: {$sectionManagerName}",
            'changed_by' => $user->id,
        ]);

        return back()->with('success', "{$sectionManagerName} unassigned from application successfully.");
    }

    /**
     * Unassign billing manager from the application.
     */
    public function unassignBilling(Application $application): RedirectResponse
    {
        $user = auth()->user();

        // Verify application is assigned to this accessories manager
        if ($application->assigned_accessories_manager_id !== $user->id) {
            abort(403, 'You do not have access to this application.');
        }

        $billingManagerName = $application->assignedBillingManager ? $application->assignedBillingManager->name : 'Unknown';
        $application->update([
            'assigned_billing_manager_id' => null,
            'payment_status' => Application::PAYMENT_PENDING,
        ]);

        // Add status history
        $application->statusHistory()->create([
            'from_status' => $application->status,
            'to_status' => $application->status,
            'notes' => "Unassigned from Billing Manager: {$billingManagerName}",
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Billing manager unassigned from application successfully.');
    }
}
