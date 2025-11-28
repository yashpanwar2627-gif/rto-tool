<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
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
        return view('auth.profile', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Update the user's profile.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $this->userService->update(
            auth()->user(),
            $request->validated()
        );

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
