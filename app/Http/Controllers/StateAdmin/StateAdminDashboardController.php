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

        $stats = [
            'total_users' => User::where('state_id', $stateId)
                ->orWhereIn('district_id', $districtIds)
                ->count(),
            'active_users' => User::where('status', User::STATUS_ACTIVE)
                ->where(function ($q) use ($stateId, $districtIds) {
                    $q->where('state_id', $stateId)
                      ->orWhereIn('district_id', $districtIds);
                })
                ->count(),
            'district_admins' => User::where('role', User::ROLE_ADMIN_DISTRICT)
                ->whereIn('district_id', $districtIds)
                ->count(),
            'processors' => User::where('role', User::ROLE_DOCUMENT_PROCESSOR)
                ->whereIn('district_id', $districtIds)
                ->count(),
            'applications' => Application::whereHas('customer', function ($q) use ($stateId, $districtIds) {
                $q->where('state_id', $stateId)
                  ->orWhereIn('district_id', $districtIds);
            })->count(),
            'pending_applications' => Application::where('status', 'pending')
                ->whereHas('customer', function ($q) use ($stateId, $districtIds) {
                    $q->where('state_id', $stateId)
                      ->orWhereIn('district_id', $districtIds);
                })->count(),
        ];

        // Users by district
        $usersByDistrict = $districts->map(function ($district) {
            return [
                'id' => $district->id,
                'name' => $district->name,
                'users_count' => User::where('district_id', $district->id)->count(),
                'active_count' => User::where('district_id', $district->id)
                    ->where('status', User::STATUS_ACTIVE)
                    ->count(),
            ];
        });

        // Recent users in state
        $recentUsers = User::where('state_id', $stateId)
            ->orWhereIn('district_id', $districtIds)
            ->latest()
            ->take(5)
            ->get();

        // Recent applications
        $recentApplications = Application::with('customer')
            ->whereHas('customer', function ($q) use ($stateId, $districtIds) {
                $q->where('state_id', $stateId)
                  ->orWhereIn('district_id', $districtIds);
            })
            ->latest()
            ->take(5)
            ->get();

        $state = $user->state;

        return view('state-admin.dashboard', compact(
            'stats', 'usersByDistrict', 'recentUsers', 'recentApplications', 'state', 'districts'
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
