<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'lesson_id',
        'created_by',
        'title',
        'description',
        'type',
        'is_published',
        'due_at',
        'allow_late',
        'allow_resubmit',
        'max_score',
        'time_limit_minutes',
        'attempt_limit',
        'auto_grade',
        'max_file_mb',
        'max_duration_seconds',
        'allowed_mimes',

    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'is_published' => 'boolean',
        'allow_late' => 'boolean',
        'allow_resubmit' => 'boolean',
        'auto_grade' => 'boolean',
        'due_at' => 'datetime',
        'allowed_mimes' => 'array',
    ];

    /**
     * Lesson material this assignment belongs to.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(LessonMaterial::class, 'lesson_id');
    }

    /**
     * Instructor (user) who created the assignment.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Assignment questions (for quizzes).
     */
    public function questions(): HasMany
    {
        return $this->hasMany(AssignmentQuestion::class);
    }

    /**
     * Student submissions.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    /**
     * Quiz attempts.
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(AssignmentAttempt::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

}
