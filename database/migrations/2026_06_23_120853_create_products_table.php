<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('price')->nullable();
            $table->string('monthly_price')->nullable();
            $table->string('tbc_monthly')->nullable();
            $table->string('bog_monthly')->nullable();
            $table->string('credo_monthly')->nullable();

            $table->string('image')->nullable();
            $table->json('gallery')->nullable();

            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            $table->json('specs')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
