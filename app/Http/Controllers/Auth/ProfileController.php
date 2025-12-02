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
        $districts = District::where('state_id', $request->state_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
            
        return response()->json(['districts' => $districts]);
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
}
