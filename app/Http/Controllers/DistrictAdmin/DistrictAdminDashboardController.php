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

        $stats = [
            'total_users' => User::where('district_id', $districtId)->count(),
            'active_users' => User::where('district_id', $districtId)
                ->where('status', User::STATUS_ACTIVE)
                ->count(),
            'processors' => User::where('district_id', $districtId)
                ->where('role', User::ROLE_DOCUMENT_PROCESSOR)
                ->count(),
            'customers' => User::where('district_id', $districtId)
                ->where('role', User::ROLE_CUSTOMER)
                ->count(),
            'applications' => Application::whereHas('customer', function ($q) use ($districtId) {
                $q->where('district_id', $districtId);
            })->count(),
            'pending_applications' => Application::where('status', 'pending')
                ->whereHas('customer', function ($q) use ($districtId) {
                    $q->where('district_id', $districtId);
                })->count(),
            'completed_applications' => Application::where('status', 'completed')
                ->whereHas('customer', function ($q) use ($districtId) {
                    $q->where('district_id', $districtId);
                })->count(),
        ];

        // Users by role in this district
        $usersByRole = User::where('district_id', $districtId)
            ->selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role')
            ->toArray();

        // Recent users
        $recentUsers = User::where('district_id', $districtId)
            ->latest()
            ->take(5)
            ->get();

        // Recent applications
        $recentApplications = Application::with('customer')
            ->whereHas('customer', function ($q) use ($districtId) {
                $q->where('district_id', $districtId);
            })
            ->latest()
            ->take(5)
            ->get();

        // Application status breakdown
        $applicationsByStatus = Application::whereHas('customer', function ($q) use ($districtId) {
            $q->where('district_id', $districtId);
        })
        ->selectRaw('status, count(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status')
        ->toArray();

        $district = $user->district;

        return view('district-admin.dashboard', compact(
            'stats', 'usersByRole', 'recentUsers', 'recentApplications', 'applicationsByStatus', 'district'
        ));
    }
}
