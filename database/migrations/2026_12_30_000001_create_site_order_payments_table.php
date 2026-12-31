<?php

use App\Services\SettingsRepository;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Which payment belongs to which order of the website: app/Site/OrderPayments.php */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_order_payments', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 20);
            $table->unsignedBigInteger('course_id');
            $table->foreignId('payment_id')->nullable()->constrained('payments')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['order_number', 'course_id']);
        });

        // Our prices are in taka. EduEx starts with dollars, and showed "USD" before them
        $settings = app(SettingsRepository::class);
        $platform = $settings->get('platform.general');
        if (($platform['default_currency'] ?? '') === 'USD') {
            $settings->set('platform.general', ['default_currency' => 'BDT'] + $platform, 'platform', 'array');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_order_payments');
    }
};
