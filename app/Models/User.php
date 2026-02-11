<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     *
     * Notes:
     * - User table contains only core auth fields.
     * - Profile-specific fields live in students / instructors tables.
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'account_status',
        'approved_at',
    ];


    /**
     * Attributes hidden from serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Student profile (if role = student)
     */
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Instructor profile (if role = instructor)
     */
    public function instructor()
    {
        return $this->hasOne(Instructor::class);
    }

    /**
     * Unified accessor for profile data.
     */
    public function getProfileAttribute()
    {
        if ($this->role === 'student') {
            return $this->student;
        }

        if ($this->role === 'instructor') {
            return $this->instructor;
        }

        return null;
    }

    /**
     * Enrolled courses (students only)
     *
     * Notes:
     * - course_enrolls.student_id → students.id
     * - students.user_id → users.id
     * - Accessed safely through the student relation
     */
    public function enrolledCourses()
    {
        if ($this->role !== 'student' || !$this->student) {
            return collect();
        }

        return $this->student
            ->belongsToMany(
                Course::class,
                'course_enrolls',
                'student_id',
                'course_id'
            )
            ->withTimestamps()
            ->get();
    }

}
