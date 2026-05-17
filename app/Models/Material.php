<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'topic',
        'order',
        'is_active',
        'difficulty_level', // rendah | sedang | tinggi
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the topic label in human-readable form.
     */
    public function getTopicLabelAttribute(): string
    {
        return match ($this->topic) {
            'variables_data_types'   => 'Variables & Data Types',
            'operators'              => 'Operators',
            'conditional_statements' => 'Conditional Statements',
            'loops'                  => 'Loops',
            'arrays'                 => 'Arrays',
            'functions'              => 'Functions',
            default                  => ucfirst($this->topic),
        };
    }

    /**
     * Get the human-readable label for the difficulty level.
     */
    public function getDifficultyLabelAttribute(): string
    {
        return match ($this->difficulty_level) {
            'rendah' => 'Pemula',
            'sedang' => 'Menengah',
            'tinggi' => 'Mahir',
            default  => 'Umum',
        };
    }

    /**
     * Get Bootstrap color class for the difficulty badge.
     */
    public function getDifficultyColorAttribute(): string
    {
        return match ($this->difficulty_level) {
            'rendah' => 'danger',
            'sedang' => 'warning',
            'tinggi' => 'success',
            default  => 'secondary',
        };
    }

    /**
     * A material can have many quizzes.
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }
}
