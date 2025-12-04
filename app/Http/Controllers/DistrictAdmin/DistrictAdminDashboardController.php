<?php

namespace App\Http\Controllers\DistrictAdmin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\View\View;

class DistrictAdminDashboardController extends Controller
{
    /**
     * Display the district admin dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();
        $districtId = $user->district_id;
        $district = $user->district;
        $districtName = $district ? $district->name : null;

        // Count users in this district (excluding district admin itself)
        $stats = [
            'total_users' => User::where('district_id', $districtId)
                ->where('role', '!=', User::ROLE_ADMIN_DISTRICT)
                ->count(),
            'active_users' => User::where('district_id', $districtId)
                ->where('status', User::STATUS_ACTIVE)
                ->where('role', '!=', User::ROLE_ADMIN_DISTRICT)
                ->count(),
            'processors' => User::where('district_id', $districtId)
                ->where('role', User::ROLE_DOCUMENT_PROCESSOR)
                ->count(),
            'customers' => User::where('district_id', $districtId)
                ->where('role', User::ROLE_CUSTOMER)
                ->count(),
            // Count applications by vehicle's city (district)
            'applications' => Application::whereHas('vehicleDetail', function ($q) use ($districtName) {
                $q->where('city', $districtName);
            })->count(),
            'pending_applications' => Application::where('status', 'pending')
                ->whereHas('vehicleDetail', function ($q) use ($districtName) {
                    $q->where('city', $districtName);
                })->count(),
            'completed_applications' => Application::where('status', 'completed')
                ->whereHas('vehicleDetail', function ($q) use ($districtName) {
                    $q->where('city', $districtName);
                })->count(),
        ];

        // Users by role in this district (excluding district admin)
        $usersByRole = User::where('district_id', $districtId)
            ->where('role', '!=', User::ROLE_ADMIN_DISTRICT)
            ->selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role')
            ->toArray();

        // Active users by role in this district (excluding district admin)
        $activeUsersByRole = User::where('district_id', $districtId)
            ->where('status', User::STATUS_ACTIVE)
            ->where('role', '!=', User::ROLE_ADMIN_DISTRICT)
            ->selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role')
            ->toArray();

        // Processors list for expandable section
        $processorsList = User::where('district_id', $districtId)
            ->where('role', User::ROLE_DOCUMENT_PROCESSOR)
            ->orderBy('name')
            ->get();

        // Recent users in district (excluding district admin)
        $recentUsers = User::where('district_id', $districtId)
            ->where('role', '!=', User::ROLE_ADMIN_DISTRICT)
            ->latest()
            ->take(5)
            ->get();

        // Recent applications by vehicle's city
        $recentApplications = Application::with('customer')
            ->whereHas('vehicleDetail', function ($q) use ($districtName) {
                $q->where('city', $districtName);
            })
            ->latest()
            ->take(5)
            ->get();

        // Application status breakdown by vehicle's city
        $applicationsByStatus = Application::whereHas('vehicleDetail', function ($q) use ($districtName) {
            $q->where('city', $districtName);
        })
        ->selectRaw('status, count(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status')
        ->toArray();

        return view('district-admin.dashboard', compact(
            'stats', 'usersByRole', 'activeUsersByRole', 'processorsList', 'recentUsers', 'recentApplications', 'applicationsByStatus', 'district'
        ));
    }
}
