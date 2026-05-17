<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_attempt_id',
        'user_id',
        'category',
        'recommendation_text',
        'suggested_materials',
        'is_read',
    ];

    protected $casts = [
        'suggested_materials' => 'array',
        'is_read'             => 'boolean',
    ];

    /**
     * A recommendation belongs to a quiz attempt.
     */
    public function quizAttempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class);
    }

    /**
     * A recommendation belongs to a user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
