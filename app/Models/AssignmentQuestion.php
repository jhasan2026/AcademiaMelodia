<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentQuestion extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'assignment_id',
        'type',
        'prompt',
        'options',
        'correct_answer',
        'points',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'options' => 'array',
    ];

    /**
     * Parent assignment.
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
}
