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
        Schema::table('live_class_attendances', function (Blueprint $table) {
            $table->unsignedInteger('delay_minutes')->nullable()->after('joined_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('live_class_attendances', function (Blueprint $table) {
            $table->dropColumn('delay_minutes');
        });
    }
};

