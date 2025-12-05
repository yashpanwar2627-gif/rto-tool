<?php

namespace App\Http\Controllers\StateAdmin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\State;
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
     * Display a listing of users in the state.
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        $user = auth()->user();
        $stateId = $user->state_id;
        
        // Get state_id from user's district if state_id is null
        if (!$stateId && $user->district_id) {
            $stateId = District::find($user->district_id)?->state_id;
        }
        
        $districtIds = District::where('state_id', $stateId)->pluck('id');

        // Only show users with roles that State Admin can manage
        $allowedRoles = $this->roleService->getAllowedRolesForCreator($user);
        
        // Filter users by district_id OR state_id (to include users without district)
        $query = User::whereIn('role', $allowedRoles)
            ->where(function ($q) use ($districtIds, $stateId) {
                $q->whereIn('district_id', $districtIds)
                  ->orWhere('state_id', $stateId);
            });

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

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }

        $users = $query->with(['state', 'district.state'])->latest()->paginate(15);

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            $paginationHtml = '';
            if ($users->hasPages()) {
                $paginationHtml = $users->withQueryString()->links()->toHtml();
            }
            return response()->json([
                'html' => view('state-admin.users._table_rows', compact('users'))->render(),
                'pagination' => $paginationHtml,
            ]);
        }

        $roles = $this->roleService->getAllowedRolesForCreator($user);
        $statuses = User::getAllStatuses();
        $districts = District::where('state_id', $stateId)->where('is_active', true)->orderBy('name')->get();

        return view('state-admin.users.index', compact('users', 'roles', 'statuses', 'districts'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $user = auth()->user();
        $stateId = $user->state_id;
        
        $roles = $this->roleService->getAllowedRolesForCreator($user);
        $statuses = User::getAllStatuses();
        $districts = District::where('state_id', $stateId)->where('is_active', true)->orderBy('name')->get();
        $state = $user->state;

        return view('state-admin.users.create', compact('roles', 'statuses', 'districts', 'state'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $stateId = $user->state_id;
        $districtIds = District::where('state_id', $stateId)->pluck('id')->toArray();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in($this->roleService->getAllowedRolesForCreator($user))],
            'status' => ['required', Rule::in(User::getAllStatuses())],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'district_id' => ['nullable', Rule::in($districtIds)],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['email_verified_at'] = now();
        $validated['state_id'] = $stateId;

        // District Admin gets district only
        if ($validated['role'] === User::ROLE_ADMIN_DISTRICT) {
            $validated['state_id'] = null;
        } else {
            $validated['district_id'] = $request->district_id;
        }

        User::create($validated);

        return redirect()->route('state-admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        $this->authorizeUserAccess($user);
        $user->load(['state', 'district.state']);
        return view('state-admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $this->authorizeUserAccess($user);
        
        $currentUser = auth()->user();
        $stateId = $currentUser->state_id;
        
        $roles = $this->roleService->getAllowedRolesForCreator($currentUser);
        $statuses = User::getAllStatuses();
        $districts = District::where('state_id', $stateId)->where('is_active', true)->orderBy('name')->get();
        $state = $currentUser->state;

        return view('state-admin.users.edit', compact('user', 'roles', 'statuses', 'districts', 'state'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeUserAccess($user);
        
        $currentUser = auth()->user();
        $stateId = $currentUser->state_id;
        $districtIds = District::where('state_id', $stateId)->pluck('id')->toArray();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in($this->roleService->getAllowedRolesForCreator($currentUser))],
            'status' => ['required', Rule::in(User::getAllStatuses())],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'district_id' => ['nullable', Rule::in($districtIds)],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // District Admin gets district only
        if ($validated['role'] === User::ROLE_ADMIN_DISTRICT) {
            $validated['state_id'] = null;
        } else {
            $validated['state_id'] = $stateId;
            $validated['district_id'] = $request->district_id;
        }

        $user->update($validated);

        return redirect()->route('state-admin.users.index')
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

        return redirect()->route('state-admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Check if the current user can access the given user.
     */
    protected function authorizeUserAccess(User $user): void
    {
        $currentUser = auth()->user();
        $stateId = $currentUser->state_id;
        
        // Get state_id from user's district if state_id is null
        if (!$stateId && $currentUser->district_id) {
            $stateId = District::find($currentUser->district_id)?->state_id;
        }
        
        $districtIds = District::where('state_id', $stateId)->pluck('id')->toArray();
        $allowedRoles = $this->roleService->getAllowedRolesForCreator($currentUser);

        // Check if user's role is manageable by State Admin
        if (!in_array($user->role, $allowedRoles)) {
            abort(403, 'You do not have permission to manage this user.');
        }

        // Check if user belongs to this state (by district_id OR state_id)
        $belongsToState = in_array($user->district_id, $districtIds) || $user->state_id === $stateId;
        if (!$belongsToState) {
            abort(403, 'You do not have permission to access this user.');
        }
    }
}
