<?php

namespace App\Http\Controllers\DistrictAdmin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\User;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Display a listing of users in the district.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $districtId = $user->district_id;

        // Only show users with roles that District Admin can manage
        $allowedRoles = $this->roleService->getAllowedRolesForCreator($user);
        
        $query = User::whereIn('role', $allowedRoles)
            ->where('district_id', $districtId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->with(['district.state'])->latest()->paginate(15);

        $roles = $this->roleService->getAllowedRolesForCreator($user);
        $statuses = User::getAllStatuses();
        $district = $user->district;

        return view('district-admin.users.index', compact('users', 'roles', 'statuses', 'district'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $user = auth()->user();
        
        $roles = $this->roleService->getAllowedRolesForCreator($user);
        $statuses = User::getAllStatuses();
        $district = $user->district;

        return view('district-admin.users.create', compact('roles', 'statuses', 'district'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $districtId = $user->district_id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in($this->roleService->getAllowedRolesForCreator($user))],
            'status' => ['required', Rule::in(User::getAllStatuses())],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['email_verified_at'] = now();
        $validated['district_id'] = $districtId;

        User::create($validated);

        return redirect()->route('district-admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        $this->authorizeUserAccess($user);
        $user->load(['district.state']);
        return view('district-admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $this->authorizeUserAccess($user);
        
        $currentUser = auth()->user();
        
        $roles = $this->roleService->getAllowedRolesForCreator($currentUser);
        $statuses = User::getAllStatuses();
        $district = $currentUser->district;

        return view('district-admin.users.edit', compact('user', 'roles', 'statuses', 'district'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeUserAccess($user);
        
        $currentUser = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in($this->roleService->getAllowedRolesForCreator($currentUser))],
            'status' => ['required', Rule::in(User::getAllStatuses())],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('district-admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->authorizeUserAccess($user);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('district-admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Check if the current user can access the given user.
     */
    protected function authorizeUserAccess(User $user): void
    {
        $currentUser = auth()->user();
        $districtId = $currentUser->district_id;
        $allowedRoles = $this->roleService->getAllowedRolesForCreator($currentUser);

        // Check if user's role is manageable by District Admin
        if (!in_array($user->role, $allowedRoles)) {
            abort(403, 'You do not have permission to manage this user.');
        }

        // Check if user belongs to this district
        if ($user->district_id !== $districtId) {
            abort(403, 'You do not have permission to access this user.');
        }
    }
}
