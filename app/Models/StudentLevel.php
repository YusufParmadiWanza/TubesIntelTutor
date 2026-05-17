<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * StudentLevel Model
 *
 * Tracks each student's KNN-classified ability level.
 * Multiple records per student = history of level changes over time.
 * The latest record represents the current level used for adaptive recommendations.
 */
class StudentLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'level',
        'quiz_attempt_id',
    ];

    /**
     * Get the human-readable label for the level.
     */
    public function getLevelLabelAttribute(): string
    {
        return match ($this->level) {
            'rendah' => 'Pemula (Rendah)',
            'sedang' => 'Menengah (Sedang)',
            'tinggi' => 'Mahir (Tinggi)',
            default  => 'Belum Diklasifikasi',
        };
    }

    /**
     * Get the Bootstrap color class for the level badge.
     */
    public function getLevelColorAttribute(): string
    {
        return match ($this->level) {
            'rendah' => 'danger',
            'sedang' => 'warning',
            'tinggi' => 'success',
            default  => 'secondary',
        };
    }

    /**
     * Get the FontAwesome icon for the level.
     */
    public function getLevelIconAttribute(): string
    {
        return match ($this->level) {
            'rendah' => 'fas fa-seedling',
            'sedang' => 'fas fa-chart-line',
            'tinggi' => 'fas fa-star',
            default  => 'fas fa-question-circle',
        };
    }

    /**
     * A student level record belongs to a user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * A student level record optionally belongs to a quiz attempt.
     */
    public function quizAttempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class);
    }

    /**
     * Map KNN English category to Indonesian level string.
     */
    public static function fromKnnCategory(string $knnCategory): string
    {
        return match ($knnCategory) {
            'Low'    => 'rendah',
            'Medium' => 'sedang',
            'High'   => 'tinggi',
            default  => 'sedang',
        };
    }
}
