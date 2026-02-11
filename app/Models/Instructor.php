<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Instructor extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'user_id',
        'bio',
        'specialization',
        'experience_years',
        'profile_pic',
        'qualification',
        'cv_path',
    ];


    /**
     * Related user account (role = instructor).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
