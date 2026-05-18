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
        Schema::create('assessment_slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deck_id')->constrained('assessment_decks')->cascadeOnDelete();
            $table->enum('card_type', [
                'me_not_me',
                'like_dislike',
                'yes_no',
                'multiple_choice',
                'frequency',
                'likert_5',
                'image_pick',
                'swipe'
            ]);
            $table->text('prompt')->nullable();
            $table->string('image')->nullable();
            $table->json('media')->nullable();
            $table->json('dimension_mapping');
            $table->integer('time_limit_seconds')->nullable();
            $table->boolean('auto_advance')->default(false);
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_slides');
    }
};
