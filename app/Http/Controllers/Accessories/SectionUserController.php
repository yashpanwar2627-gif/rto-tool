<?php

namespace App\Http\Controllers\Accessories;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SectionUserController extends Controller
{
    /**
     * Get section roles that accessories manager can manage.
     */
    private function getSectionRoles(): array
    {
        return User::getAccessorySectionRoles();
    }

    /**
     * Display a listing of section users.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $districtId = $user->district_id;
        $district = $user->district;

        $query = User::whereIn('role', $this->getSectionRoles())
            ->where('district_id', $districtId);

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $sectionUsers = $query->latest()->paginate(15)->withQueryString();

        // Count by role
        $roleStats = User::whereIn('role', $this->getSectionRoles())
            ->where('district_id', $districtId)
            ->selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role')
            ->toArray();

        return view('accessories.section-users.index', compact('sectionUsers', 'roleStats', 'district'));
    }

    /**
     * Show the form for creating a new section user.
     */
    public function create(): View
    {
        $user = auth()->user();
        $district = $user->district;
        $sectionRoles = $this->getSectionRoles();

        return view('accessories.section-users.create', compact('district', 'sectionRoles'));
    }

    /**
     * Store a newly created section user.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:' . implode(',', $this->getSectionRoles())],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => User::STATUS_ACTIVE,
            'district_id' => $user->district_id,
            'state_id' => $user->state_id,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('accessories.section-users.index')
            ->with('success', 'Section user created successfully.');
    }

    /**
     * Display the specified section user.
     */
    public function show(User $sectionUser): View
    {
        $user = auth()->user();

        // Verify user belongs to this district and is a section role
        if ($sectionUser->district_id !== $user->district_id || !in_array($sectionUser->role, $this->getSectionRoles())) {
            abort(403, 'You do not have access to this user.');
        }

        return view('accessories.section-users.show', compact('sectionUser'));
    }

    /**
     * Show the form for editing the specified section user.
     */
    public function edit(User $sectionUser): View
    {
        $user = auth()->user();
        $district = $user->district;
        $sectionRoles = $this->getSectionRoles();

        // Verify user belongs to this district and is a section role
        if ($sectionUser->district_id !== $user->district_id || !in_array($sectionUser->role, $this->getSectionRoles())) {
            abort(403, 'You do not have access to this user.');
        }

        return view('accessories.section-users.edit', compact('sectionUser', 'district', 'sectionRoles'));
    }

    /**
     * Update the specified section user.
     */
    public function update(Request $request, User $sectionUser): RedirectResponse
    {
        $user = auth()->user();

        // Verify user belongs to this district and is a section role
        if ($sectionUser->district_id !== $user->district_id || !in_array($sectionUser->role, $this->getSectionRoles())) {
            abort(403, 'You do not have access to this user.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $sectionUser->id],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:' . implode(',', $this->getSectionRoles())],
            'status' => ['required', 'in:' . implode(',', User::getAllStatuses())],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $sectionUser->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'status' => $request->status,
        ]);

        if ($request->filled('password')) {
            $sectionUser->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('accessories.section-users.index')
            ->with('success', 'Section user updated successfully.');
    }

    /**
     * Remove the specified section user.
     */
    public function destroy(User $sectionUser): RedirectResponse
    {
        $user = auth()->user();

        // Verify user belongs to this district and is a section role
        if ($sectionUser->district_id !== $user->district_id || !in_array($sectionUser->role, $this->getSectionRoles())) {
            abort(403, 'You do not have access to this user.');
        }

        $sectionUser->delete();

        return redirect()->route('accessories.section-users.index')
            ->with('success', 'Section user deleted successfully.');
    }
}
