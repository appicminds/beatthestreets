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
        Schema::create('assessment_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
            $table->foreignId('slide_id')->constrained('assessment_slides');
            $table->foreignId('option_id')->nullable()->constrained('assessment_slide_options');
            $table->string('answer_value')->nullable();
            $table->integer('reaction_time_ms')->nullable();
            $table->integer('slide_order_position');
            $table->timestamp('answered_at');
            $table->timestamps();
            $table->unique(['attempt_id', 'slide_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_responses');
    }
};
