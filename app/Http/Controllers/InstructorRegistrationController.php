<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\User;
use Illuminate\Http\Request;

class InstructorRegistrationController extends Controller
{
    public function create(Request $request)
    {
        $userId = $request->session()->get('pending_instructor_user_id');

        if (!$userId) {
            return redirect('/register')->with('success', 'Please register first.');
        }

        return view('auth.instructor-details');
    }

    public function store(Request $request)
    {
        $userId = $request->session()->get('pending_instructor_user_id');

        if (!$userId) {
            return redirect('/register')->with('success', 'Please register first.');
        }

        $user = User::findOrFail($userId);

        if ($user->role !== 'instructor') {
            return redirect('/register');
        }

        $data = $request->validate([
            'qualification'     => ['required', 'string', 'max:255'],
            'specialization'    => ['nullable', 'string', 'max:255'],
            'experience_years'  => ['nullable', 'integer', 'min:0', 'max:60'],
            'bio'               => ['nullable', 'string', 'max:2000'],
            'cv'                => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], // 5MB
        ]);

        // Store CV
        $cvPath = $request->file('cv')->store('instructor_cvs', 'public');

        Instructor::updateOrCreate(
            ['user_id' => $user->id],
            [
                'qualification' => $data['qualification'],
                'specialization' => $data['specialization'] ?? null,
                'experience_years' => $data['experience_years'] ?? null,
                'bio' => $data['bio'] ?? null,
                'cv_path' => $cvPath,
            ]
        );

        // clear session id
        $request->session()->forget('pending_instructor_user_id');

        return redirect('/login')->with(
            'success',
            'Instructor details submitted. Please wait for admin approval before logging in.'
        );
    }
}
