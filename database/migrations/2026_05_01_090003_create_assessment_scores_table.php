<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assessment_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
            $table->string('dimension');
            $table->decimal('raw_score', 8, 2);
            $table->decimal('normalized_score', 5, 2);
            $table->enum('level', ['low', 'medium', 'high'])->nullable();
            $table->integer('rank')->nullable();
            $table->timestamps();
            $table->index(['attempt_id', 'dimension']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_scores');
    }
};
