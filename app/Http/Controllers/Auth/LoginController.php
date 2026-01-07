<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showAdminLoginForm(): View
    {
        return view('auth.login-admin');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Verify user is admin
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! $user->is_admin) {
            return back()->withErrors([
                'email' => 'Invalid credentials or not an admin account.',
            ])->onlyInput('email');
        }

        if (auth()->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    public function showWorkerLoginForm(): View
    {
        return view('auth.login-worker');
    }

    public function workerLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find worker by username
        $user = User::where('username', $validated['username'])->first();

        if (! $user || $user->is_admin) {
            return back()->withErrors([
                'username' => 'Invalid credentials or not a worker account.',
            ])->onlyInput('username');
        }

        // Attempt authentication with email-based credentials
        if (auth()->attempt(['email' => $user->email, 'password' => $validated['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('worker.dashboard');
        }

        return back()->withErrors([
            'username' => 'Invalid credentials.',
        ])->onlyInput('username');
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function showObserverLoginForm(): View
    {
        return view('auth.login-observer');
    }

    public function observerLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find observer by username
        $user = User::where('username', $validated['username'])->first();

        if (! $user || ! $user->isObserver()) {
            return back()->withErrors([
                'username' => 'Invalid credentials or not an observer account.',
            ])->onlyInput('username');
        }

        // Attempt authentication with email-based credentials
        if (auth()->attempt(['email' => $user->email, 'password' => $validated['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('observer.dashboard');
        }

        return back()->withErrors([
            'username' => 'Invalid credentials.',
        ])->onlyInput('username');
    }
}
