<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->boolean('reviews_enabled')->default(false)->after('lead_form_success_text');
            $table->string('reviews_title')->nullable()->after('reviews_enabled');
            $table->unsignedTinyInteger('reviews_count')->default(6)->after('reviews_title');
            $table->string('reviews_source')->default('auto')->after('reviews_count');
            $table->json('reviews_manual_ids')->nullable()->after('reviews_source');
        });
    }

    public function down(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->dropColumn([
                'reviews_enabled',
                'reviews_title',
                'reviews_count',
                'reviews_source',
                'reviews_manual_ids',
            ]);
        });
    }
};
