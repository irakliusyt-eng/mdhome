<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landing_page_id')->nullable()->constrained('landing_pages')->nullOnDelete();

            $table->string('name');
            $table->string('phone');

            $table->string('landing_title')->nullable();
            $table->string('landing_slug')->nullable();
            $table->string('product_title')->nullable();
            $table->string('page_url')->nullable();

            $table->string('status')->default('new');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_leads');
    }
};
