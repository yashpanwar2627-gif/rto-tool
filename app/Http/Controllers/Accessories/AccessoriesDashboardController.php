<?php

namespace App\Http\Controllers\Accessories;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\View\View;

class AccessoriesDashboardController extends Controller
{
    /**
     * Display the accessories manager dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();
        $districtId = $user->district_id;
        $district = $user->district;

        // Get applications assigned to this accessories manager
        $applicationsQuery = Application::where('assigned_accessories_manager_id', $user->id);

        $stats = [
            'total_applications' => (clone $applicationsQuery)->count(),
            'pending_section' => (clone $applicationsQuery)->whereNull('assigned_section_manager_id')->count(),
            'pending_billing' => (clone $applicationsQuery)->whereNull('assigned_billing_manager_id')->count(),
            'pending_payment' => (clone $applicationsQuery)->where('payment_status', Application::PAYMENT_PENDING)->count(),
            'completed_applications' => (clone $applicationsQuery)->where('status', Application::STATUS_COMPLETED)->count(),
        ];

        // Applications by status
        $applicationsByStatus = (clone $applicationsQuery)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Applications by payment status
        $applicationsByPaymentStatus = (clone $applicationsQuery)
            ->selectRaw('payment_status, count(*) as count')
            ->groupBy('payment_status')
            ->pluck('count', 'payment_status')
            ->toArray();

        // Get section managers in this district
        $sectionManagers = User::where('district_id', $districtId)
            ->whereIn('role', User::getAccessorySectionRoles())
            ->where('status', User::STATUS_ACTIVE)
            ->get();

        // Get billing managers in this district
        $billingManagers = User::where('district_id', $districtId)
            ->where('role', User::ROLE_BILLING_MANAGER)
            ->where('status', User::STATUS_ACTIVE)
            ->get();

        // Recent applications assigned to this accessories manager
        $recentApplications = Application::with(['customer', 'assignedProcessor', 'assignedSectionManager', 'assignedBillingManager', 'vehicleDetail'])
            ->where('assigned_accessories_manager_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('accessories.dashboard', compact(
            'stats',
            'applicationsByStatus',
            'applicationsByPaymentStatus',
            'sectionManagers',
            'billingManagers',
            'recentApplications',
            'district'
        ));
    }
}
