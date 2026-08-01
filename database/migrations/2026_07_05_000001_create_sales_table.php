<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // "Eid Mega Sale 2026"
            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('badge_label')->default('SALE'); // "11.11", "EID", "FLASH"
            $table->string('badge_color')->default('#E8000D');
            $table->enum('discount_type', ['percentage', 'fixed']);
            $table->decimal('discount_value', 10, 2);
            $table->decimal('min_order', 10, 2)->default(0);
            $table->datetime('start_date');
            $table->datetime('end_date');
            $table->boolean('show_countdown')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('sale_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->unique(['sale_id', 'product_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_products');
        Schema::dropIfExists('sales');
    }
};
