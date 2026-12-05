<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variant_id')
                ->constrained('product_variants')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->integer('change_qty');
            $table->unsignedInteger('qty_after');
            $table->enum('reason', ['import', 'order', 'cancel', 'adjust', 'return']);
            $table->string('reference', 50)->nullable();
            $table->string('note', 255)->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->timestamps();
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE inventory_logs ADD CONSTRAINT chk_inv_change CHECK (change_qty <> 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
    }
};
