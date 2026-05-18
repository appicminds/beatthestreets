<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('archetype_career', function (Blueprint $table) {
            $table->id();
            $table->foreignId('archetype_id')->constrained('archetypes')->cascadeOnDelete();
            $table->foreignId('career_id')->constrained('careers')->cascadeOnDelete();
            $table->unique(['archetype_id', 'career_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archetype_career');
    }
};
