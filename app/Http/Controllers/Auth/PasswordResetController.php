<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Mail\ResetPassword;
use App\Models\AuditLog;
use App\Services\TokenService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected TokenService $tokenService
    ) {}

    /**
     * Show the forgot password form.
     */
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link.
     */
    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        $user = $this->userService->findByEmail($request->email);

        // Always show same message to prevent email enumeration
        $successMessage = 'If your email is registered, you will receive a password reset link shortly.';

        if ($user) {
            $token = $this->tokenService->generatePasswordResetToken($user);
            Mail::to($user->email)->send(new ResetPassword($user, $token));
        }

        return back()->with('success', $successMessage);
    }

    /**
     * Show the reset password form.
     */
    public function showResetForm(string $token): View|RedirectResponse
    {
        // Validate token exists (but don't reveal if it's valid)
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Reset the password.
     */
    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        $user = $this->tokenService->validatePasswordResetToken($request->token);

        if (!$user || $user->email !== $request->email) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid or expired password reset link.']);
        }

        // Update password
        $this->userService->updatePassword($user, $request->password);

        // Invalidate the token
        $this->tokenService->invalidatePasswordResetToken($request->token);

        // Invalidate all sessions for this user
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->delete();

        // Log password reset
        AuditLog::log(
            AuditLog::ACTION_PASSWORD_RESET,
            request()->ip(),
            $user->id
        );

        return redirect()->route('login')
            ->with('success', 'Password reset successfully! You can now log in with your new password.');
    }
}
