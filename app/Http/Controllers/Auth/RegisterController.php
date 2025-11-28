<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Mail\VerifyEmail;
use App\Services\TokenService;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected TokenService $tokenService
    ) {}

    /**
     * Show the registration form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = $this->userService->create($request->validated());

        // Generate verification token and send email
        $token = $this->tokenService->generateVerificationToken($user);
        
        Mail::to($user->email)->send(new VerifyEmail($user, $token));

        return redirect()->route('login')
            ->with('success', 'Registration successful! Please check your email to verify your account.');
    }

    /**
     * Verify email with token.
     */
    public function verify(string $token): RedirectResponse
    {
        $user = $this->tokenService->validateVerificationToken($token);

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Invalid or expired verification link. Please request a new one.']);
        }

        $this->userService->verifyEmail($user);
        $this->tokenService->invalidateVerificationToken($token);

        return redirect()->route('login')
            ->with('success', 'Email verified successfully! You can now log in.');
    }

    /**
     * Resend verification email.
     */
    public function resendVerification(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate(['email' => 'required|email']);

        $user = $this->userService->findByEmail($request->email);

        // Always show success message to prevent email enumeration
        $successMessage = 'If your email is registered, you will receive a verification link shortly.';

        if ($user && !$user->isVerified()) {
            $token = $this->tokenService->generateVerificationToken($user);
            Mail::to($user->email)->send(new VerifyEmail($user, $token));
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => $successMessage]);
        }

        return back()->with('success', $successMessage);
    }
}
