<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('other_categories', 'mobile_product_id')) {
            Schema::table('other_categories', function (Blueprint $table) {
                $table->foreignId('mobile_product_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('products')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('other_categories', 'mobile_product_id')) {
            Schema::table('other_categories', function (Blueprint $table) {
                $table->dropConstrainedForeignId('mobile_product_id');
            });
        }
    }
};
