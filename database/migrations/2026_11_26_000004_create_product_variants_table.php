<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('sku', 50)->unique();
            $table->unsignedInteger('weight_gram')->nullable();
            $table->string('grind_type', 50)->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('stock_qty')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(10);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['product_id', 'weight_gram', 'grind_type'], 'uq_variant_spec');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE product_variants ADD CONSTRAINT chk_variant_price CHECK (price > 0)');
            DB::statement('ALTER TABLE product_variants ADD CONSTRAINT chk_variant_stock CHECK (stock_qty >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
