<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('installment_bank_settings', function (Blueprint $table) {
            $table->id();
            $table->string('bank_key')->unique();
            $table->string('label');
            $table->boolean('is_enabled')->default(true);
            $table->decimal('annual_interest_rate', 5, 2)->default(0);
            $table->boolean('is_zero_percent')->default(false);
            $table->decimal('commission_amount', 10, 2)->default(0);
            $table->boolean('commission_included_in_payment')->default(false);
            $table->json('allowed_terms');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('installment_calculator_settings', function (Blueprint $table) {
            $table->id();
            $table->text('disclaimer_text');
            $table->timestamps();
        });

        $terms = json_encode([3, 6, 9, 12, 18, 24, 36, 48]);
        $now = now();

        DB::table('installment_bank_settings')->insert([
            [
                'bank_key' => 'tbc',
                'label' => 'თიბისი ბანკი',
                'is_enabled' => true,
                'annual_interest_rate' => 0,
                'is_zero_percent' => true,
                'commission_amount' => 0,
                'commission_included_in_payment' => false,
                'allowed_terms' => $terms,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'bank_key' => 'bog',
                'label' => 'საქართველოს ბანკი',
                'is_enabled' => true,
                'annual_interest_rate' => 0,
                'is_zero_percent' => true,
                'commission_amount' => 0,
                'commission_included_in_payment' => false,
                'allowed_terms' => $terms,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'bank_key' => 'credo',
                'label' => 'კრედო ბანკი',
                'is_enabled' => true,
                'annual_interest_rate' => 0,
                'is_zero_percent' => true,
                'commission_amount' => 0,
                'commission_included_in_payment' => false,
                'allowed_terms' => $terms,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('installment_calculator_settings')->insert([
            'disclaimer_text' => 'გამოთვლა საორიენტაციოა. საბოლოო პირობები, საპროცენტო განაკვეთი და ყოველთვიური გადასახადი განისაზღვრება ბანკის მიერ განაცხადის განხილვის შემდეგ.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('installment_calculator_settings');
        Schema::dropIfExists('installment_bank_settings');
    }
};
