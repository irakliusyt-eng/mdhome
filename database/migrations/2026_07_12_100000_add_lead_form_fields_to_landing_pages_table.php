<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->boolean('lead_form_enabled')->default(true)->after('is_active');
            $table->string('lead_form_title')->nullable()->after('lead_form_enabled');
            $table->string('lead_form_button_text')->nullable()->after('lead_form_title');
            $table->string('lead_form_success_text')->nullable()->after('lead_form_button_text');
        });
    }

    public function down(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->dropColumn([
                'lead_form_enabled',
                'lead_form_title',
                'lead_form_button_text',
                'lead_form_success_text',
            ]);
        });
    }
};
