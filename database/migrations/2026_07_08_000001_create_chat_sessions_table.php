<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('guest_token')->nullable()->index();
            $table->string('guest_name')->nullable();
            $table->enum('status', ['bot', 'live', 'resolved'])->default('bot');
            $table->string('bot_context')->nullable(); // e.g. awaiting_order_number, awaiting_product_name
            $table->timestamp('last_message_at')->nullable();
            $table->unsignedInteger('admin_unread_count')->default(0);
            $table->unsignedInteger('customer_unread_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_sessions');
    }
};
