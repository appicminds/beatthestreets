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
        Schema::table('events', function (Blueprint $table) {
            $table->string('google_form_url', 500)->nullable()->after('image');
            $table->string('registration_type', 20)->default('internal')->after('google_form_url'); // internal|google_form|external
            $table->string('external_registration_url', 500)->nullable()->after('registration_type');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['google_form_url', 'registration_type', 'external_registration_url']);
        });
    }
};
