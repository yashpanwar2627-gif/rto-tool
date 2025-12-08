<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Models\State;
use App\Models\District;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    /**
     * Show the profile page.
     */
    public function show(): View
    {
        $states = State::where('is_active', true)->orderBy('name')->get();
        $districts = [];
        
        $user = auth()->user();
        if ($user->state_id) {
            $districts = District::where('state_id', $user->state_id)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }
        
        return view('auth.profile', [
            'user' => $user,
            'states' => $states,
            'districts' => $districts,
        ]);
    }
    
    /**
     * Get districts by state ID (AJAX).
     */
    public function getDistricts(Request $request): JsonResponse
    {
        $user = auth()->user();
        $userDistrictId = $user->district_id;
        
        // Get districts with user counts
        $districts = District::where('state_id', $request->state_id)
            ->where('is_active', true)
            ->withCount(['users' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get(['id', 'name']);
        
        // Sort: User's district first, then districts with users (by count desc), then alphabetically
        $sorted = $districts->sortBy(function ($district) use ($userDistrictId) {
            if ($district->id === $userDistrictId) {
                return '0_' . $district->name; // User's district first
            } elseif ($district->users_count > 0) {
                return '1_' . str_pad(9999 - $district->users_count, 4, '0', STR_PAD_LEFT) . '_' . $district->name;
            } else {
                return '2_' . $district->name; // Zero count districts alphabetically
            }
        })->values();
        
        return response()->json([
            'districts' => $sorted->map(function ($d) use ($userDistrictId) {
                return [
                    'id' => $d->id,
                    'name' => $d->name,
                    'users_count' => $d->users_count,
                    'is_user_district' => $d->id === $userDistrictId,
                ];
            }),
            'user_district_id' => $userDistrictId,
        ]);
    }

    /**
     * Update the user's profile.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = auth()->user();
        
        $this->userService->update(
            $user,
            $request->validated()
        );

        // Redirect customer to dashboard after profile update
        if ($user->isCustomer()) {
            return redirect()->route('customer.dashboard')->with('success', 'Profile updated successfully.');
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Change the user's password.
     */
    public function changePassword(ChangePasswordRequest $request): RedirectResponse
    {
        $this->userService->updatePassword(
            auth()->user(),
            $request->password
        );

        return back()->with('success', 'Password changed successfully.');
    }

    /**
     * Show the site settings page.
     */
    public function siteSettings(): View
    {
        return view('auth.site-settings');
    }

    /**
     * Update site settings (logo and favicon).
     */
    public function updateSiteSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:1024',
        ]);

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logo->move(public_path('images'), 'logo.png');
        }

        if ($request->hasFile('favicon')) {
            $favicon = $request->file('favicon');
            $favicon->move(public_path(), 'favicon.ico');
        }

        return back()->with('success', 'Site settings updated successfully.');
    }
}
