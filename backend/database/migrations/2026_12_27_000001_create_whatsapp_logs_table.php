<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('to', 30)->nullable();
            $table->string('template', 20);
            // Tells a repeat of the same template apart (see SendOrderWhatsApp::$key).
            $table->string('key', 40)->default('');
            // The exact message, saved when it is sent.
            $table->text('text')->nullable();
            // queued | sent (accepted by the hub) | failed | skipped (no longer needed when it was due)
            $table->string('status', 20)->default('queued')->index();
            $table->text('error')->nullable();
            // When it is due, if held for quiet hours or a reminder.
            $table->timestamp('send_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_logs');
    }
};
