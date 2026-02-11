<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssignmentAttempt extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'assignment_id',
        'user_id',
        'student_id',
        'answers',
        'submitted_at',
        'score',
        'graded_at',
        'feedback',
        'audio_path',
        'audio_original_name',
        'audio_size_bytes',
        'audio_mime',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'answers' => 'array',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'is_late' => 'boolean',
        'graded_at' => 'datetime',
    ];

    /**
     * Parent assignment.
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * Student (user) who made the attempt.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Answers given in this attempt.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(AssignmentAttemptAnswer::class);
    }

    /**
     * Check if the attempt has been submitted.
     */
    public function isSubmitted(): bool
    {
        return $this->submitted_at !== null;
    }
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

}
