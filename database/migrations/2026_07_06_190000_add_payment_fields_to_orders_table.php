<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'amount')) {
                $table->decimal('amount', 10, 2)->nullable()->after('months');
            }

            if (!Schema::hasColumn('orders', 'currency')) {
                $table->string('currency', 3)->nullable()->after('amount');
            }

            if (!Schema::hasColumn('orders', 'flitt_order_id')) {
                $table->string('flitt_order_id')->nullable()->unique()->after('currency');
            }

            if (!Schema::hasColumn('orders', 'flitt_payment_id')) {
                $table->string('flitt_payment_id')->nullable()->after('flitt_order_id');
            }

            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status')->nullable()->after('flitt_payment_id');
            }

            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['amount', 'currency', 'flitt_order_id', 'flitt_payment_id', 'payment_status', 'paid_at'] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
