<?php

use App\Services\SettingsRepository;
use App\Site\TeacherShare;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Who got the share of a payment: app/Site/TeacherShare.php */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_order_payments', function (Blueprint $table) {
            $table->foreignId('teacher_id')->nullable()->after('payment_id')->constrained('users')->nullOnDelete();
        });

        TeacherShare::setStart(app(SettingsRepository::class));
    }

    public function down(): void
    {
        Schema::table('site_order_payments', fn (Blueprint $table) => $table->dropConstrainedForeignId('teacher_id'));
    }
};
