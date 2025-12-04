<?php

namespace App\Http\Controllers\StateAdmin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\District;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StateAdminDashboardController extends Controller
{
    /**
     * Display the state admin dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();
        $stateId = $user->state_id;

        // Get districts in this state
        $districts = District::where('state_id', $stateId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $districtIds = $districts->pluck('id');

        // Exclude state admin from counts (only count users in districts)
        $stats = [
            'total_users' => User::where('role', '!=', User::ROLE_ADMIN_STATE)
                ->whereIn('district_id', $districtIds)
                ->count(),
            'active_users' => User::where('status', User::STATUS_ACTIVE)
                ->where('role', '!=', User::ROLE_ADMIN_STATE)
                ->whereIn('district_id', $districtIds)
                ->count(),
            'district_admins' => User::where('role', User::ROLE_ADMIN_DISTRICT)
                ->whereIn('district_id', $districtIds)
                ->count(),
            'processors' => User::where('role', User::ROLE_DOCUMENT_PROCESSOR)
                ->whereIn('district_id', $districtIds)
                ->count(),
            'applications' => Application::whereHas('vehicleDetail', function ($q) use ($user) {
                $q->where('state', $user->state ? $user->state->name : null);
            })->count(),
            'pending_applications' => Application::where('status', 'pending')
                ->whereHas('vehicleDetail', function ($q) use ($user) {
                    $q->where('state', $user->state ? $user->state->name : null);
                })->count(),
        ];

        // District-wise stats for expandable sections (excluding state admin)
        $districtStats = $districts->map(function ($district) use ($user) {
            $stateName = $user->state ? $user->state->name : null;
            return [
                'id' => $district->id,
                'name' => $district->name,
                'users_count' => User::where('district_id', $district->id)
                    ->where('role', '!=', User::ROLE_ADMIN_STATE)
                    ->count(),
                'active_count' => User::where('district_id', $district->id)
                    ->where('status', User::STATUS_ACTIVE)
                    ->where('role', '!=', User::ROLE_ADMIN_STATE)
                    ->count(),
                'admin_count' => User::where('district_id', $district->id)
                    ->where('role', User::ROLE_ADMIN_DISTRICT)
                    ->count(),
                'applications_count' => Application::whereHas('vehicleDetail', function ($q) use ($district) {
                    $q->where('city', $district->name);
                })->count(),
            ];
        });

        // Users by district (for backward compatibility)
        $usersByDistrict = $districtStats;

        // Recent users in state (excluding state admin)
        $recentUsers = User::where('role', '!=', User::ROLE_ADMIN_STATE)
            ->whereIn('district_id', $districtIds)
            ->latest()
            ->take(5)
            ->get();

        // Recent applications (by vehicle's state)
        $stateName = $user->state ? $user->state->name : null;
        $recentApplications = Application::with('customer')
            ->whereHas('vehicleDetail', function ($q) use ($stateName) {
                $q->where('state', $stateName);
            })
            ->latest()
            ->take(5)
            ->get();

        $state = $user->state;

        return view('state-admin.dashboard', compact(
            'stats', 'usersByDistrict', 'districtStats', 'recentUsers', 'recentApplications', 'state', 'districts'
        ));
    }

    /**
     * Get district stats (AJAX).
     */
    public function getDistrictStats(Request $request): JsonResponse
    {
        $districtId = $request->district_id;
        
        $stats = [
            'total_users' => User::where('district_id', $districtId)->count(),
            'active_users' => User::where('district_id', $districtId)
                ->where('status', User::STATUS_ACTIVE)
                ->count(),
            'applications' => Application::whereHas('customer', function ($q) use ($districtId) {
                $q->where('district_id', $districtId);
            })->count(),
        ];

        return response()->json($stats);
    }
}
