<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('eps_merchant_transaction_id')->nullable()->after('xpay_transaction_id');
            $table->string('eps_transaction_id')->nullable()->after('eps_merchant_transaction_id');
        });

        DB::statement("ALTER TABLE payments MODIFY COLUMN payment_method ENUM('razorpay', 'offline', 'stripe', 'paystack', 'flutterwave', 'paypal', 'sslcommerz', 'mollie', 'bkash', 'xpay', 'eps') NOT NULL");

        // Insert EPS payment gateway record
        DB::table('payment_gateway_settings')->insertOrIgnore([
            'identifier'           => 'eps',
            'name'                 => 'EPS (Easy Payment System)',
            'type'                 => 'online',
            'credentials'          => json_encode([
                'merchant_id' => env('EPS_MERCHANT_ID', ''),
                'store_id'    => env('EPS_STORE_ID', ''),
                'username'    => env('EPS_USERNAME', ''),
                'password'    => env('EPS_PASSWORD', ''),
                'hash_key'    => env('EPS_HASH_KEY', ''),
                'mode'        => env('EPS_MODE', 'sandbox'),
            ]),
            'is_enabled'           => false,
            'offline_instructions' => null,
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('payment_gateway_settings')->where('identifier', 'eps')->delete();

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['eps_merchant_transaction_id', 'eps_transaction_id']);
        });

        DB::statement("ALTER TABLE payments MODIFY COLUMN payment_method ENUM('razorpay', 'offline', 'stripe', 'paystack', 'flutterwave', 'paypal', 'sslcommerz', 'mollie', 'bkash', 'xpay') NOT NULL");
    }
};

