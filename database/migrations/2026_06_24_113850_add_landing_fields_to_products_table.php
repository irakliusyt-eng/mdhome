<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'landing_enabled')) {
                $table->boolean('landing_enabled')->default(false)->after('sort_order');
            }

            if (!Schema::hasColumn('products', 'landing_template')) {
                $table->string('landing_template')->nullable()->after('landing_enabled');
            }

            if (!Schema::hasColumn('products', 'landing_title')) {
                $table->string('landing_title')->nullable()->after('landing_template');
            }

            if (!Schema::hasColumn('products', 'landing_subtitle')) {
                $table->text('landing_subtitle')->nullable()->after('landing_title');
            }

            if (!Schema::hasColumn('products', 'landing_hero_image')) {
                $table->string('landing_hero_image')->nullable()->after('landing_subtitle');
            }

            if (!Schema::hasColumn('products', 'landing_cta_text')) {
                $table->string('landing_cta_text')->nullable()->after('landing_hero_image');
            }

            if (!Schema::hasColumn('products', 'landing_badge_1')) {
                $table->string('landing_badge_1')->nullable()->after('landing_cta_text');
            }

            if (!Schema::hasColumn('products', 'landing_badge_2')) {
                $table->string('landing_badge_2')->nullable()->after('landing_badge_1');
            }

            if (!Schema::hasColumn('products', 'landing_badge_3')) {
                $table->string('landing_badge_3')->nullable()->after('landing_badge_2');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach ([
                'landing_enabled',
                'landing_template',
                'landing_title',
                'landing_subtitle',
                'landing_hero_image',
                'landing_cta_text',
                'landing_badge_1',
                'landing_badge_2',
                'landing_badge_3',
            ] as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
