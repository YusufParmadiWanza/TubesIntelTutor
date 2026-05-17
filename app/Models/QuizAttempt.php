<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'started_at',
        'finished_at',
        'duration_seconds',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'score',
        'knn_category',
        'status',
    ];

    protected $casts = [
        'started_at'  => 'datetime',
        'finished_at' => 'datetime',
        'score'       => 'decimal:2',
    ];

    /**
     * Get the badge color class for the KNN category.
     */
    public function getCategoryBadgeAttribute(): string
    {
        return match ($this->knn_category) {
            'High'   => 'success',
            'Medium' => 'warning',
            'Low'    => 'danger',
            default  => 'secondary',
        };
    }

    /**
     * An attempt belongs to a user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * An attempt belongs to a quiz.
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * An attempt has many answers.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    /**
     * An attempt has one recommendation.
     */
    public function recommendation(): HasOne
    {
        return $this->hasOne(Recommendation::class);
    }
}
