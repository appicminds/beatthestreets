<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('program_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('title', 255)->nullable();
            $table->text('content')->nullable();
            $table->string('image', 500)->nullable();
            $table->enum('layout', ['image-right', 'image-left', 'text-only'])->default('image-right');
            $table->unsignedInteger('order')->default(0)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_sections');
    }
};
