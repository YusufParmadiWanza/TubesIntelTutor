<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create student_levels table.
 *
 * Stores the latest (and historical) KNN classification per student.
 * This enables the adaptive system to track student progress over time
 * independently from individual quiz attempts.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // KNN result mapped to Indonesian labels
            $table->enum('level', ['rendah', 'sedang', 'tinggi'])->default('rendah');
            // Reference to the quiz attempt that produced this classification
            $table->foreignId('quiz_attempt_id')->nullable()->constrained('quiz_attempts')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_levels');
    }
};
