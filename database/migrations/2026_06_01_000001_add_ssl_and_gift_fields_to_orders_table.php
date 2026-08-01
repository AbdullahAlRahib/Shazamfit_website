<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // SSLCommerz payment tracking
            $table->string('transaction_id')->nullable()->after('payment_status');
            $table->string('ssl_session_id')->nullable()->after('transaction_id');
            // Gift address flag — when true, COD is not allowed
            $table->boolean('is_gift')->default(false)->after('ssl_session_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['transaction_id', 'ssl_session_id', 'is_gift']);
        });
    }
};
