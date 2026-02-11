<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * Core users (idempotent: re-running won’t create duplicates)
         * UserObserver will automatically create Student/Instructor profiles.
         */

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'role' => 'admin',
                'first_name' => 'Dummy',
                'last_name'  => 'Admin',
                'password'   => Hash::make('admin1234'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'instructor@gmail.com'],
            [
                'role' => 'instructor',
                'first_name' => 'Dummy',
                'last_name'  => 'Instructor',
                'password'   => Hash::make('instructor1234'),
                'email_verified_at' => now(),
                'account_status' => 'approved',
            ]
        );

        User::updateOrCreate(
            ['email' => 'student@gmail.com'],
            [
                'role' => 'student',
                'first_name' => 'Dummy',
                'last_name'  => 'Student',
                'password'   => Hash::make('student1234'),
                'email_verified_at' => now(),
            ]
        );

        /**
         * Bulk test users
         * Make sure generated emails are unique.
         */
        User::factory()
            ->count(5)
            ->state(['role' => 'student'])
            ->sequence(fn () => ['email' => fake()->unique()->safeEmail()])
            ->create();

        User::factory()
            ->count(5)
            ->state(['role' => 'instructor'])
            ->sequence(fn () => ['email' => fake()->unique()->safeEmail()])
            ->create();

        User::factory()
            ->count(5)
            ->instructor()
            ->pending()
            ->sequence(fn () => ['email' => fake()->unique()->safeEmail()])
            ->create();

        User::factory()
            ->count(2)
            ->instructor()
            ->rejected()
            ->sequence(fn () => ['email' => fake()->unique()->safeEmail()])
            ->create();

        /**
         * No manual Student::factory() or Instructor::factory()
         * because UserObserver already creates them.
         */
    }
}
