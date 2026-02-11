<?php

namespace App\Observers;

use App\Models\Instructor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    public function created(User $user): void
    {
        Log::info('User created', [
            'id'   => $user->id,
            'role' => $user->role,
        ]);

        $this->ensureProfile($user);

        // Set default account status (avoid recursion)
        if (empty($user->account_status)) {
            if ($user->role === 'instructor') {
                $user->account_status = 'pending';
                $user->approved_at = null;
            } else {
                $user->account_status = 'approved';
                $user->approved_at = now();
            }

            $user->saveQuietly();
        }
    }

    public function updated(User $user): void
    {
        if (! $user->wasChanged('role')) {
            return;
        }

        Log::info('User role updated', [
            'id'      => $user->id,
            'oldRole' => $user->getOriginal('role'),
            'newRole' => $user->role,
        ]);

        $this->ensureProfile($user);

        // Optional: update account status when role changes
        if ($user->role === 'instructor' && $user->account_status !== 'pending') {
            $user->account_status = 'pending';
            $user->approved_at = null;
            $user->saveQuietly();
        }

        if ($user->role !== 'instructor' && $user->account_status !== 'approved') {
            $user->account_status = 'approved';
            $user->approved_at = now();
            $user->saveQuietly();
        }
    }

    private function ensureProfile(User $user): void
    {
        if ($user->role === 'student') {
            // idempotent: won't create duplicate user_id
            Student::firstOrCreate(['user_id' => $user->id]);
        }

        if ($user->role === 'instructor') {
            // idempotent: won't create duplicate user_id
            Instructor::firstOrCreate(['user_id' => $user->id]);
        }
    }

    public function deleted(User $user): void
    {
        // related profiles removed via cascadeOnDelete
    }
}
