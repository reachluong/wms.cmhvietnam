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
        Schema::table('product_masters', function (Blueprint $table) {
            // Add fields: category_id, description, min_stock, is_active
            $table->foreignId('category_id')->nullable()->after('name')->constrained('product_categories')->nullOnDelete();
            $table->string('description')->nullable()->after('category_id');
            $table->decimal('min_stock', 15, 2)->default(0.00)->after('opening_stock');
            $table->boolean('is_active')->default(true)->after('min_stock');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_masters', function (Blueprint $table) {
            //
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'description', 'min_stock', 'is_active']);

        });
    }
};