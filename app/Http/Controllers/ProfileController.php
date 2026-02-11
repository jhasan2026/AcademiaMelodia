<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Get current logged-in user and their role profile model.
     */
    protected function getProfile(): array
    {
        $user = Auth::user();
        abort_unless($user, 403);

        $profile = null;

        if ($user->role === 'student') {
            $profile = $user->student;
        } elseif ($user->role === 'instructor') {
            $profile = $user->instructor;
        } elseif ($user->role === 'admin') {
            // Admin has no separate profile table in your schema
            $profile = null;
        }

        return [$user, $profile];
    }

    public function show()
    {
        [$user, $profile] = $this->getProfile();

        return view('profile.show', compact('user', 'profile'));
    }

    public function edit()
    {
        [$user, $profile] = $this->getProfile();

        return view('profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        [$user, $profile] = $this->getProfile();

        // Validate general user fields
        $validated = $request->validate([
            'first_name'  => ['required', 'string', 'max:255'],
            'last_name'   => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users,email,' . $user->id],
            'profile_pic' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
        ]);

        // Role-specific validation & update
        if ($user->role === 'student') {
            abort_unless($profile, 403, 'Student profile not found.');

            $roleData = $request->validate([
                'gender'        => ['nullable', 'in:male,female,other'],
                'date_of_birth' => ['nullable', 'date'],
            ]);

            $profile->update([
                'gender'        => $roleData['gender'] ?? null,
                'date_of_birth' => $roleData['date_of_birth'] ?? null,
            ]);
        } elseif ($user->role === 'instructor') {
            abort_unless($profile, 403, 'Instructor profile not found.');

            $roleData = $request->validate([
                'bio'              => ['nullable', 'string'],
                'specialization'   => ['nullable', 'string'],
                'experience_years' => ['nullable', 'integer', 'min:0'],
            ]);

            $profile->update([
                'bio'              => $roleData['bio'] ?? null,
                'specialization'   => $roleData['specialization'] ?? null,
                'experience_years' => $roleData['experience_years'] ?? null,
            ]);
        }

        // Handle profile picture upload (only if a profile model exists)
        if ($request->hasFile('profile_pic') && $profile) {
            // Delete old file if it was stored in public disk under profiles/
            if ($profile->profile_pic && str_starts_with($profile->profile_pic, 'profiles/')) {
                Storage::disk('public')->delete($profile->profile_pic);
            }

            $path = $request->file('profile_pic')->store('profiles', 'public');

            $profile->update([
                'profile_pic' => $path, // store relative path like "profiles/xxx.png"
            ]);
        } elseif ($profile && !$profile->profile_pic) {
            // Default image path (you can adjust this asset)
            $profile->update([
                'profile_pic' => 'images/default.png',
            ]);
        }

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile updated successfully.');
    }
}
