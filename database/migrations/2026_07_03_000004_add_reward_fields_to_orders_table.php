<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('reward_points_redeemed')->default(0)->after('discount_amount');
            $table->decimal('reward_discount_amount', 10, 2)->default(0)->after('reward_points_redeemed');
            $table->boolean('order_points_awarded')->default(false)->after('reward_discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['reward_points_redeemed', 'reward_discount_amount', 'order_points_awarded']);
        });
    }
};
