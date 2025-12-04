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
        $districtName = $district ? $district->name : null;

        // Get applications in this district (by vehicle's city)
        $applicationsQuery = Application::whereHas('vehicleDetail', function ($q) use ($districtName) {
            $q->where('city', $districtName);
        });

        $stats = [
            'total_applications' => (clone $applicationsQuery)->count(),
            'pending_assignment' => (clone $applicationsQuery)->whereNull('assigned_to')
                ->whereIn('status', [Application::STATUS_SUBMITTED, Application::STATUS_UNDER_REVIEW])
                ->count(),
            'assigned_applications' => (clone $applicationsQuery)->whereNotNull('assigned_to')->count(),
            'completed_applications' => (clone $applicationsQuery)->where('status', Application::STATUS_COMPLETED)->count(),
        ];

        // Applications by status
        $applicationsByStatus = (clone $applicationsQuery)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Get processors in this district
        $processors = User::where('district_id', $districtId)
            ->where('role', User::ROLE_DOCUMENT_PROCESSOR)
            ->where('status', User::STATUS_ACTIVE)
            ->get();

        // Recent applications
        $recentApplications = Application::with(['customer', 'assignedProcessor', 'vehicleDetail'])
            ->whereHas('vehicleDetail', function ($q) use ($districtName) {
                $q->where('city', $districtName);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('accessories.dashboard', compact(
            'stats',
            'applicationsByStatus',
            'processors',
            'recentApplications',
            'district'
        ));
    }
}
