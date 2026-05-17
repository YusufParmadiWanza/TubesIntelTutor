<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KnnTraining extends Model
{
    use HasFactory;

    protected $fillable = [
        'score',
        'wrong_answer_count',
        'duration_seconds',
        'category',
        'label',
    ];

    protected $casts = [
        'score' => 'decimal:2',
    ];
}
