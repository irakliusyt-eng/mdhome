<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('landing_page_id')->nullable()->constrained('landing_pages')->nullOnDelete();

            $table->string('source')->default('website');
            $table->string('type')->default('order');
            $table->string('status')->default('new');

            $table->string('product_title')->nullable();

            $table->string('customer_name')->nullable();
            $table->string('customer_phone');
            $table->string('customer_city')->nullable();

            $table->string('bank')->nullable();
            $table->integer('months')->nullable();

            $table->text('comment')->nullable();
            $table->text('admin_note')->nullable();

            $table->string('sms_status')->nullable();

            $table->timestamp('called_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'type']);
            $table->index('customer_phone');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
