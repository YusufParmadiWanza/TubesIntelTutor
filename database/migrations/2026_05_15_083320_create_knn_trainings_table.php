<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knn_trainings', function (Blueprint $table) {
            $table->id();
            $table->decimal('score', 5, 2);            // 0-100
            $table->integer('wrong_answer_count');      // number of wrong answers
            $table->integer('duration_seconds');        // time taken in seconds
            $table->enum('category', ['Low', 'Medium', 'High']); // training label
            $table->string('label')->nullable();        // optional descriptive label
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knn_trainings');
    }
};
