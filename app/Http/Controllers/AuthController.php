<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** Show login page. */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /** Validate credentials and sign the user in. */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['name' => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            $homeRoute = Auth::user()?->role === 'admin'
                ? 'admin.leave-requests.index'
                : 'leave-requests.index';

            return redirect()->intended(route($homeRoute));
        }

        return back()->withErrors([
            'username' => 'Invalid username or password.',
        ])->onlyInput('username');
    }

    /** Show registration page. */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /** Create a new user account and log in. */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,name'],
            'password' => ['required', 'string', 'min:8', 'regex:/[^A-Za-z0-9]/', 'confirmed'],
        ], [
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must include at least 1 symbol.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $user = User::query()->create([
            'name' => $validated['username'],
            'email' => $validated['username'].'@local.test',
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('leave-requests.index')->with('success', 'Account created successfully.');
    }

    /** Sign out the current user safely. */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
