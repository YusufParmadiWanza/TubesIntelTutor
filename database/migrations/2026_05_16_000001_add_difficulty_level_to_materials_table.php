<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Add difficulty_level to materials table.
 *
 * Adds a difficulty classification (rendah/sedang/tinggi) to each material
 * so the adaptive recommendation engine can match materials to student levels.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            // difficulty_level maps to KNN categories: rendah=Low, sedang=Medium, tinggi=High
            $table->enum('difficulty_level', ['rendah', 'sedang', 'tinggi'])
                  ->default('sedang')
                  ->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn('difficulty_level');
        });
    }
};
