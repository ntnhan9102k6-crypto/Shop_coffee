<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 20)->unique();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('promotion_id')
                ->nullable()
                ->constrained('promotions')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->string('recipient', 100);
            $table->string('phone', 15);
            $table->string('shipping_address', 500)->nullable();
            $table->enum('delivery_method', ['delivery', 'pickup']);
            $table->string('note', 500)->nullable();
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('shipping_fee')->default(0);
            $table->unsignedInteger('total');
            $table->enum('status', [
                'pending',
                'confirmed',
                'preparing',
                'shipping',
                'ready_pickup',
                'delivered',
                'delivery_failed',
                'completed',
                'cancelled',
            ])->default('pending')->index();
            $table->string('cancel_reason', 255)->nullable();
            $table->string('idempotency_token', 64)->unique();
            $table->timestamps();

            $table->index('created_at');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE orders ADD CONSTRAINT chk_order_total CHECK (total = subtotal - discount_amount + shipping_fee)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
