<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homepage_slides', function (Blueprint $table) {
            $table->foreignId('product_1_id')->nullable()->after('image')->constrained('products')->nullOnDelete();
            $table->foreignId('product_2_id')->nullable()->after('product_1_id')->constrained('products')->nullOnDelete();
            $table->foreignId('product_3_id')->nullable()->after('product_2_id')->constrained('products')->nullOnDelete();
            $table->foreignId('product_4_id')->nullable()->after('product_3_id')->constrained('products')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('homepage_slides', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_1_id');
            $table->dropConstrainedForeignId('product_2_id');
            $table->dropConstrainedForeignId('product_3_id');
            $table->dropConstrainedForeignId('product_4_id');
        });
    }
};
