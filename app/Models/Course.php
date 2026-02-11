<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    /**
     * Notes:
     * - Keep fillable aligned with the `courses` table columns.
     * - Enrollment status & student_id belong to `course_enrolls` (pivot), not `courses`.
     */
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'duration_week',
        'instrument_name',
        'instrument_image',
        'rating',
        'payment',
        'room_number',
        'course_level',
        'calendar_color',
        'timezone',
        'meeting_link',
    ];

    /**
     * Course topics.
     */
    public function course_topics(): HasMany
    {
        return $this->hasMany(CourseTopic::class);
    }

    /**
     * Creator (admin/instructor user who created the course).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Enrollment requests/records for this course.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(CourseEnroll::class, 'course_id');
    }

    /**
     * Comments / reviews.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    /**
     * Instructor assignments (pivot table records).
     */
    public function assigned_courses(): HasMany
    {
        return $this->hasMany(AssignedCourse::class, 'course_id');
    }

    /**
     * Lesson materials.
     */
    public function lessonMaterials(): HasMany
    {
        return $this->hasMany(LessonMaterial::class, 'course_id');
    }

    /**
     * Approved students (Student model) via course_enrolls.
     */
    public function approvedStudents(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'course_enrolls', 'course_id', 'student_id')
            ->withPivot('enroll_status')
            ->wherePivot('enroll_status', 'approved');
    }

    /**
     * Assignments via lesson materials.
     */
    public function assignments(): HasManyThrough
    {
        return $this->hasManyThrough(
            Assignment::class,
            LessonMaterial::class,
            'course_id', // FK on lesson_materials table
            'lesson_id', // FK on assignments table
            'id',        // Local key on courses table
            'id'         // Local key on lesson_materials table
        );
    }

    /**
     * Weekly/recurring schedules.
     */


    public function isCompletedBy(User $user): bool
    {
        $studentId = optional($user->student)->id; // assumes User->student relation

        if (!$studentId) {
            return false;
        }

        return CourseEnroll::where('course_id', $this->id)
            ->where('student_id', $studentId)
            ->whereNotNull('completed_at')
            ->exists();
    }

    public function schedules()
    {
        return $this->hasMany(CourseSchedule::class);
    }


    // assuming students enrolled via pivot (course_user)
    public function students()
    {
        return $this->belongsToMany(User::class, 'course_user')->withTimestamps();
    }

    public function attendanceSessions()
    {
        return $this->hasMany(AttendanceSession::class);
    }


}
