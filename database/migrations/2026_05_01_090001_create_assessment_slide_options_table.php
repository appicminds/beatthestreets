<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assessment_slide_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slide_id')->constrained('assessment_slides')->cascadeOnDelete();
            $table->string('label');
            $table->string('text')->nullable();
            $table->string('image')->nullable();
            $table->json('dimension_weights')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_slide_options');
    }
};
