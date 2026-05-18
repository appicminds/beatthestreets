<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assessment_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
            $table->foreignId('archetype_id')->nullable()->constrained('archetypes')->nullOnDelete();
            $table->string('personality_blend_title')->nullable();
            $table->text('blend_description')->nullable();
            $table->json('strengths')->nullable();
            $table->json('growth_areas')->nullable();
            $table->json('tools_to_use')->nullable();
            $table->json('dimension_explanations')->nullable();
            $table->json('career_suggestions')->nullable();
            $table->json('benefit_tags')->nullable();
            $table->text('summary')->nullable();
            $table->string('share_token')->unique()->nullable();
            $table->json('ai_metadata')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_results');
    }
};
