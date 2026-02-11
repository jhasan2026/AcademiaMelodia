<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'confirmed', Password::min(6)],
            'role'       => ['required', 'in:admin,instructor,student'],
        ]);

        // If instructor => pending approval
        if ($attributes['role'] === 'instructor') {
            $attributes['account_status'] = 'pending';
            $attributes['approved_at'] = null;
        } else {
            $attributes['account_status'] = 'approved';
            $attributes['approved_at'] = now();
        }

        $user = User::create($attributes);

        // Student/admin: login directly
        if ($user->role !== 'instructor') {
            Auth::login($user);
            return redirect('/')->with('success', 'Account created successfully!');
        }

        // Instructor: redirect to step 2 (details + cv)
        $request->session()->put('pending_instructor_user_id', $user->id);

        return redirect()->route('register.instructor.details')
            ->with('success', 'Please complete instructor details. Your account will need admin approval.');
    }

}
