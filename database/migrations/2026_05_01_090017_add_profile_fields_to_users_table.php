<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('deactivated_at')->nullable()->after('is_active');
            $table->string('deactivation_reason')->nullable()->after('deactivated_at');
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete()->after('deactivation_reason');
            $table->string('google_id')->nullable()->after('department_id');
            $table->string('avatar')->nullable()->after('google_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn(['deactivated_at', 'deactivation_reason', 'department_id', 'google_id', 'avatar']);
        });
    }
};
