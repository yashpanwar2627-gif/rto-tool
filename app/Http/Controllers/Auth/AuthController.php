<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Show the login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $result = $this->authService->attempt(
            $request->only('email', 'password'),
            $request->boolean('remember')
        );

        if (!$result['success']) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => $result['message']])
                ->with('resend_verification', $result['resend_verification'] ?? false);
        }

        // Redirect to intended URL or role-based dashboard
        $intended = session('intended', $result['redirect']);
        session()->forget('intended');

        return redirect($intended);
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->destroySession();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}
