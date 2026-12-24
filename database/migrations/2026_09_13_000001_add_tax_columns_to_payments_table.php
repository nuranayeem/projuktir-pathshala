<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->default(0.00)->after('amount');
            $table->decimal('vat_amount', 10, 2)->default(0.00)->after('subtotal');
            $table->decimal('tax_amount', 10, 2)->default(0.00)->after('vat_amount');
            $table->decimal('gst_amount', 10, 2)->default(0.00)->after('tax_amount');
            $table->decimal('total_tax_amount', 10, 2)->default(0.00)->after('gst_amount');
            $table->json('tax_details')->nullable()->after('total_tax_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal',
                'vat_amount',
                'tax_amount',
                'gst_amount',
                'total_tax_amount',
                'tax_details',
            ]);
        });
    }
};
