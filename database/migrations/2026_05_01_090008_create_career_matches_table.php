<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('career_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
            $table->foreignId('career_id')->constrained('careers')->cascadeOnDelete();
            $table->decimal('match_percentage', 5, 2);
            $table->string('education_level')->nullable();
            $table->json('matching_dimensions')->nullable();
            $table->integer('rank');
            $table->timestamps();
            $table->index(['attempt_id', 'rank']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_matches');
    }
};
