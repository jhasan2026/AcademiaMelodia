<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'user_id',
        'gender',
        'date_of_birth',
        'profile_pic',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'gender' => 'string',
        'date_of_birth' => 'date',
    ];

    /**
     * Linked user account.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Enrolled courses with status.
     */
    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(
            Course::class,
            'course_enrolls',
            'student_id',
            'course_id'
        )
            ->withPivot('enroll_status')
            ->withTimestamps();
    }
}
