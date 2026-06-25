<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homepage_slides', function (Blueprint $table) {
            $table->foreignId('popular_massage_product_id')->nullable()->after('product_4_id')->constrained('products')->nullOnDelete();
            $table->foreignId('popular_tennis_product_id')->nullable()->after('popular_massage_product_id')->constrained('products')->nullOnDelete();
            $table->foreignId('popular_billiard_product_id')->nullable()->after('popular_tennis_product_id')->constrained('products')->nullOnDelete();
            $table->foreignId('popular_basketball_product_id')->nullable()->after('popular_billiard_product_id')->constrained('products')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('homepage_slides', function (Blueprint $table) {
            $table->dropConstrainedForeignId('popular_massage_product_id');
            $table->dropConstrainedForeignId('popular_tennis_product_id');
            $table->dropConstrainedForeignId('popular_billiard_product_id');
            $table->dropConstrainedForeignId('popular_basketball_product_id');
        });
    }
};
