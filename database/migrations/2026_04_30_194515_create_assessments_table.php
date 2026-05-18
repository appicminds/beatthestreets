<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assessment_decks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('type', ['learning_style', 'career_personality', 'big_five', 'custom'])->index();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('icon')->nullable();
            $table->integer('total_slides')->default(0);
            $table->integer('estimated_minutes')->default(2);
            $table->boolean('is_quick_mode')->default(true);
            $table->boolean('shuffle_slides')->default(false);
            $table->boolean('show_progress_bar')->default(true);
            $table->boolean('allow_back_navigation')->default(true);
            $table->json('scoring_config')->nullable();
            $table->json('ai_prompt_config')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_decks');
    }
};
