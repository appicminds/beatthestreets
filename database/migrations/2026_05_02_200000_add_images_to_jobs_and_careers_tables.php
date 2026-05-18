<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->string('cover_image')->nullable()->after('department_id');
        });

        Schema::table('careers', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description');
            $table->json('riasec_profile')->nullable()->after('skills');
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn('cover_image');
        });

        Schema::table('careers', function (Blueprint $table) {
            $table->dropColumn(['image', 'riasec_profile']);
        });
    }
};
