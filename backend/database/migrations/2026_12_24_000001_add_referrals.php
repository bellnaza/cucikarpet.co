<?php

use App\Models\Customer;
use App\Support\Referral;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            // Not unique: the same person can have several customer rows, all with the same code.
            $table->string('referral_code', 12)->nullable()->index()->after('area');
        });
        Schema::table('orders', function (Blueprint $table) {
            // "flyers", or the referral_code of the customer who shared the link. Null = came directly.
            $table->string('referral', 12)->nullable()->index()->after('source');
        });

        // Existing customers get a link too.
        DB::table('customers')->orderBy('id')->each(function ($row) {
            DB::table('customers')->where('id', $row->id)
                ->update(['referral_code' => Referral::codeFor(new Customer(['phone' => $row->phone]))]);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['referral']);
            $table->dropColumn('referral');
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['referral_code']);
            $table->dropColumn('referral_code');
        });
    }
};
