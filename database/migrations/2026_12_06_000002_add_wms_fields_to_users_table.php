<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // WMS adding fields below email field.
            $table->foreignId('company_id')->nullable()->after('email')->constrained('companies')->nullOnDelete();
            $table->string('role')->nullable()->after('company_id');
            $table->string('phone')->nullable()->after('role');
            $table->string('avatar_path')->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('avatar_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropForeign(['company_id']);
            $table->dropColumn(['company_id', 'role', 'phone', 'avatar_path', 'is_active']);
        });
    }
};
