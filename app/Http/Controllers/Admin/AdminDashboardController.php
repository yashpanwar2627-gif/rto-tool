<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\District;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the super admin dashboard.
     */
    public function index(): View
    {
        // Determine which roles to exclude based on logged in user
        $excludedRoles = [User::ROLE_SUPER_ADMIN];
        if (auth()->user()->isPartner()) {
            $excludedRoles[] = User::ROLE_PARTNER;
        }

        // Exclude roles from all counts
        $stats = [
            'total_users' => User::whereNotIn('role', $excludedRoles)->count(),
            'active_users' => User::where('status', User::STATUS_ACTIVE)
                ->whereNotIn('role', $excludedRoles)
                ->count(),
            'admins' => User::whereIn('role', [User::ROLE_ADMIN_STATE, User::ROLE_ADMIN_DISTRICT])->count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'applications' => Application::count(),
            'pending_applications' => Application::where('status', 'pending')->count(),
        ];

        $usersByRole = User::whereNotIn('role', $excludedRoles)
            ->selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role')
            ->toArray();

        // Users by State - count users by district's state
        $usersByState = State::where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($state) use ($excludedRoles) {
                $districtIds = District::where('state_id', $state->id)->pluck('id');
                $state->users_count = User::whereNotIn('role', $excludedRoles)
                    ->where(function ($q) use ($state, $districtIds) {
                        $q->where('state_id', $state->id)
                          ->orWhereIn('district_id', $districtIds);
                    })
                    ->count();
                return $state;
            });

        $recentUsers = User::whereNotIn('role', $excludedRoles)->latest()->take(5)->get();
        $recentApplications = Application::with('customer')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'usersByRole', 'usersByState', 'recentUsers', 'recentApplications'));
    }

    /**
     * Get districts with user count for a state (AJAX).
     */
    public function getDistrictUsers(Request $request): JsonResponse
    {
        $stateId = $request->state_id;
        $type = $request->type ?? 'all'; // all, active, admins
        
        $query = District::where('state_id', $stateId)
            ->where('is_active', true)
            ->orderBy('name');

        if ($type === 'active') {
            $districts = $query->withCount(['users' => function ($q) {
                $q->where('status', User::STATUS_ACTIVE);
            }])->get(['id', 'name']);
        } elseif ($type === 'admins') {
            $districts = $query->withCount(['users' => function ($q) {
                $q->whereIn('role', [User::ROLE_ADMIN_STATE, User::ROLE_ADMIN_DISTRICT]);
            }])->get(['id', 'name']);
        } else {
            $districts = $query->withCount('users')->get(['id', 'name']);
        }

        return response()->json(['districts' => $districts]);
    }

    /**
     * Get state-wise stats for a specific type (AJAX).
     */
    public function getStateStats(Request $request): JsonResponse
    {
        $type = $request->type; // active, admins, applications
        
        // Determine which roles to exclude based on logged in user
        $excludedRoles = [User::ROLE_SUPER_ADMIN];
        if (auth()->user()->isPartner()) {
            $excludedRoles[] = User::ROLE_PARTNER;
        }
        
        $states = State::where('is_active', true)->orderBy('name')->get();
        $result = [];

        foreach ($states as $state) {
            $count = 0;
            
            if ($type === 'active') {
                // Count active users by state_id or district's state
                $districtIds = District::where('state_id', $state->id)->pluck('id');
                $count = User::where('status', User::STATUS_ACTIVE)
                    ->whereNotIn('role', $excludedRoles)
                    ->where(function ($q) use ($state, $districtIds) {
                        $q->where('state_id', $state->id)
                          ->orWhereIn('district_id', $districtIds);
                    })
                    ->count();
            } elseif ($type === 'admins') {
                $districtIds = District::where('state_id', $state->id)->pluck('id');
                $count = User::whereIn('role', [User::ROLE_ADMIN_STATE, User::ROLE_ADMIN_DISTRICT])
                    ->where(function ($q) use ($state, $districtIds) {
                        $q->where('state_id', $state->id)
                          ->orWhereIn('district_id', $districtIds);
                    })
                    ->count();
            } elseif ($type === 'applications') {
                $count = Application::whereHas('vehicleDetail', function ($q) use ($state) {
                    $q->where('state', $state->name);
                })->count();
            }

            $result[] = [
                'id' => $state->id,
                'name' => $state->name,
                'count' => $count
            ];
        }

        return response()->json(['states' => $result]);
    }

    /**
     * Get district-wise applications for a state (AJAX).
     */
    public function getDistrictApplications(Request $request): JsonResponse
    {
        $stateName = $request->state_name;
        
        $state = State::where('name', $stateName)->first();
        if (!$state) {
            return response()->json(['districts' => []]);
        }

        $districts = District::where('state_id', $state->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $result = [];
        foreach ($districts as $district) {
            $count = Application::whereHas('vehicleDetail', function ($q) use ($district) {
                $q->where('city', $district->name);
            })->count();

            $result[] = [
                'id' => $district->id,
                'name' => $district->name,
                'count' => $count
            ];
        }

        return response()->json(['districts' => $result]);
    }
}
