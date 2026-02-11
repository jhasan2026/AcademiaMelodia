<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeRecording extends Model
{
    protected $fillable = [
        'course_id',
        'lesson_id',
        'student_id',
        'title',
        'notes',
        'audio_path',
        'audio_original_name',
        'audio_size_bytes',
        'audio_mime',
        'rating',
        'feedback',
        'rated_by',
        'rated_at',
        'submitted_at',
    ];

    protected $casts = [
        'rated_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(LessonMaterial::class, 'lesson_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function rater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rated_by');
    }
}
