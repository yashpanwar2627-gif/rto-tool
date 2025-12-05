<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        $query = User::query();

        // Exclude super_admin users from the list
        $query->where('role', '!=', User::ROLE_SUPER_ADMIN);
        
        // If logged in user is Partner, also exclude partner users from the list
        if (auth()->user()->isPartner()) {
            $query->where('role', '!=', User::ROLE_PARTNER);
        }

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

        // Filter by admin roles (admin_state and admin_district)
        if ($request->filled('admin_roles')) {
            $query->whereIn('role', [User::ROLE_ADMIN_STATE, User::ROLE_ADMIN_DISTRICT]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }


        $users = $query->with(['state', 'district.state'])->latest()->paginate(15);

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $paginationHtml = '';
            if ($users->hasPages()) {
                $paginationHtml = $users->withQueryString()->links()->toHtml();
            }
            return response()->json([
                'html' => view('admin.users._table_rows', compact('users'))->render(),
                'pagination' => $paginationHtml,
            ]);
        }

        $roles = User::getAllRoles();
        $statuses = User::getAllStatuses();
        $states = State::where('is_active', true)->orderBy('name')->get();
        $districts = District::where('is_active', true)->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles', 'statuses', 'states', 'districts'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $roles = User::getAllRoles();
        $statuses = User::getAllStatuses();
        $admins = User::whereIn('role', [User::ROLE_ADMIN_STATE, User::ROLE_ADMIN_DISTRICT])->get();
        $states = State::where('is_active', true)->orderBy('name')->get();
        $districts = District::where('is_active', true)->orderBy('name')->get();

        return view('admin.users.create', compact('roles', 'statuses', 'admins', 'states', 'districts'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(User::getAllRoles())],
            'status' => ['required', Rule::in(User::getAllStatuses())],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'partner_id' => ['nullable', 'exists:users,id'],
            'state_id' => ['nullable', 'exists:states,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
        ]);

        // Partner cannot create super_admin users
        if (!auth()->user()->isSuperAdmin() && $validated['role'] === User::ROLE_SUPER_ADMIN) {
            return back()->with('error', 'You do not have permission to create Super Admin users.');
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['email_verified_at'] = now();

        // State Admin gets state only
        if ($validated['role'] === User::ROLE_ADMIN_STATE) {
            $validated['district_id'] = null;
        } elseif ($validated['role'] === User::ROLE_ADMIN_DISTRICT) {
            // District Admin gets district only
            $validated['state_id'] = null;
        } else {
            // Other roles don't get state or district
            $validated['state_id'] = null;
            $validated['district_id'] = null;
        }

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        $user->load(['admin', 'teamMembers', 'applications', 'state', 'district.state']);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $roles = User::getAllRoles();
        $statuses = User::getAllStatuses();
        $admins = User::whereIn('role', [User::ROLE_ADMIN_STATE, User::ROLE_ADMIN_DISTRICT])->where('id', '!=', $user->id)->get();
        $states = State::where('is_active', true)->orderBy('name')->get();
        $districts = District::where('is_active', true)->orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles', 'statuses', 'admins', 'states', 'districts'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(User::getAllRoles())],
            'status' => ['required', Rule::in(User::getAllStatuses())],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'partner_id' => ['nullable', 'exists:users,id'],
            'state_id' => ['nullable', 'exists:states,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
        ]);

        // Partner cannot change user role to super_admin
        if (!auth()->user()->isSuperAdmin() && $validated['role'] === User::ROLE_SUPER_ADMIN) {
            return back()->with('error', 'You do not have permission to assign Super Admin role.');
        }

        // Partner cannot edit super_admin users
        if (!auth()->user()->isSuperAdmin() && $user->isSuperAdmin()) {
            return back()->with('error', 'You do not have permission to edit Super Admin users.');
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // State Admin gets state only
        if ($validated['role'] === User::ROLE_ADMIN_STATE) {
            $validated['district_id'] = null;
        } elseif ($validated['role'] === User::ROLE_ADMIN_DISTRICT) {
            // District Admin gets district only
            $validated['state_id'] = null;
        } else {
            // Other roles don't get state or district
            $validated['state_id'] = null;
            $validated['district_id'] = null;
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Partner cannot delete super_admin users
        if (auth()->user()->isPartner() && $user->isSuperAdmin()) {
            return back()->with('error', 'You do not have permission to delete Super Admin users.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
