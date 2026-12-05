<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->enum('coffee_type', ['beans', 'ground', 'instant', 'equipment', 'combo']);
            $table->string('short_description', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('origin', 100)->nullable();
            $table->string('roast_level', 100)->nullable();
            $table->enum('status', ['draft', 'active', 'hidden'])->default('draft')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index('coffee_type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
