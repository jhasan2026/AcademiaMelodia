<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        // Validate credentials
        $attributes = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt login
        if (!Auth::attempt($attributes)) {
            throw ValidationException::withMessages([
                'email' => 'Sorry, the credentials do not match.',
            ]);
        }

        // Regenerate session to prevent fixation
        // After login success:
        $request->session()->regenerate();

        $user = Auth::user();

        // Block instructor if not approved
        if ($user->role === 'instructor' && $user->account_status !== 'approved') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Your instructor account is pending admin approval.',
            ]);
        }

        return redirect('/')->with('success', 'Logged in successfully.');

    }

    public function destroy(Request $request)
    {
        Auth::logout();

        // Invalidate & regenerate session token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Logged out successfully.');
    }
}
