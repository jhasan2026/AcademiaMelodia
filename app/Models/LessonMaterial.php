<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LessonMaterial extends Model
{
    /** @use HasFactory<\Database\Factories\LessonMaterialFactory> */
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'file_path',
        'original_name',
        'size_bytes',
        'mime',
        'category',
    ];

    /**
     * Parent course.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'lesson_id');
    }
}
