<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentAttemptAnswer extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'assignment_attempt_id',
        'assignment_question_id',
        'answer',
        'option_key',
        'is_correct',
        'earned_points',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'is_correct' => 'boolean',
    ];

    /**
     * Parent assignment attempt.
     */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(AssignmentAttempt::class, 'assignment_attempt_id');
    }

    /**
     * Related assignment question.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(AssignmentQuestion::class, 'assignment_question_id');
    }
}
