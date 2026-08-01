<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('cancel_status', ['none', 'requested', 'approved', 'rejected'])->default('none')->after('status');
            $table->text('cancel_reason')->nullable()->after('cancel_status');
            $table->timestamp('cancel_requested_at')->nullable()->after('cancel_reason');
            $table->timestamp('cancel_processed_at')->nullable()->after('cancel_requested_at');
            $table->text('refund_notes')->nullable()->after('cancel_processed_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['cancel_status', 'cancel_reason', 'cancel_requested_at', 'cancel_processed_at', 'refund_notes']);
        });
    }
};
