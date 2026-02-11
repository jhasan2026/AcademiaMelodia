<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;

class AdminInstructorApprovalController extends Controller
{
    private function ensureAdmin()
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }

    public function index()
    {
        $this->ensureAdmin();

        $pending = User::where('role', 'instructor')
            ->where('account_status', 'pending')
            ->with('instructor') // if you have relation on User model (optional)
            ->latest()
            ->get();

        return view('admin.instructors-pending', compact('pending'));
    }

    public function show(User $user)
    {
        $this->ensureAdmin();

        abort_unless(
            $user->role === 'instructor' && $user->account_status === 'pending',
            404
        );

        $user->load('instructor');

        return view('admin.instructor-show', compact('user'));
    }


    public function approve(User $user)
    {
        $this->ensureAdmin();

        abort_unless($user->role === 'instructor', 404);

        $user->update([
            'account_status' => 'approved',
            'approved_at' => now(),
        ]);

        return redirect()->route('admin.instructors.pending')
            ->with('success', 'Instructor approved.');
    }

    public function reject(User $user)
    {
        $this->ensureAdmin();

        abort_unless($user->role === 'instructor', 404);

        $user->update([
            'account_status' => 'rejected',
            'approved_at' => null,
        ]);

        return redirect()->route('admin.instructors.pending')
            ->with('success', 'Instructor rejected.');
    }

    public function approved()
    {
        $this->ensureAdmin();

        $instructors = User::query()
            ->where('role', 'instructor')
            ->where('account_status', 'approved')
            ->get();

        return view('admin.instructors-approved', compact('instructors'));
    }


    public function disallow(User $user)
    {
        $this->ensureAdmin();

        abort_unless(
            $user->role === 'instructor' && $user->account_status === 'approved',
            404
        );

        $user->update([
            'account_status' => 'rejected',
        ]);

        return redirect()->route('admin.instructors.approved')
            ->with('success', 'Instructor disallowed successfully.');
    }

}
