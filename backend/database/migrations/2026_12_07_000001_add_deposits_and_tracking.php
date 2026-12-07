<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('deposit_amount', 10, 2)->default(0)->after('total');
            $table->string('deposit_status', 20)->default('none')->index()->after('deposit_amount');
            $table->timestamp('deposit_paid_at')->nullable()->after('deposit_status');
            // Secret link for the customer's tracking page (/semak/{token}).
            $table->string('tracking_token', 40)->nullable()->unique()->after('number');
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();
            // Customer's bank details for a deposit refund (stored encrypted).
            $table->text('refund_details')->nullable();
            $table->timestamp('refunded_at')->nullable();
        });

        // One row per attempt to pay online (SecurePay).
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('gateway', 20)->default('securepay');
            $table->string('kind', 20)->default('deposit');
            // Sent to the gateway as its order_number: CK-2612-0001-1, -2…
            $table->string('reference', 40)->unique();
            $table->decimal('amount', 10, 2);
            $table->string('status', 20)->default('pending')->index();
            $table->string('gateway_payment_id', 64)->nullable();
            $table->string('receipt_url')->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        // Existing orders get a tracking link too.
        DB::table('orders')->whereNull('tracking_token')->orderBy('id')->each(function ($order) {
            DB::table('orders')->where('id', $order->id)->update(['tracking_token' => Str::random(32)]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['tracking_token']);
            $table->dropIndex(['deposit_status']);
            $table->dropColumn(['deposit_amount', 'deposit_status', 'deposit_paid_at', 'tracking_token',
                'cancelled_at', 'cancel_reason', 'refund_details', 'refunded_at']);
        });
    }
};
