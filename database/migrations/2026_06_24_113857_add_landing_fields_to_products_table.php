<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Duplicate migration kept intentionally because it already exists in migration history.
        // Landing fields are handled by 2026_06_24_113850_add_landing_fields_to_products_table.
    }

    public function down(): void
    {
        // No action. This migration is intentionally neutral.
    }
};
