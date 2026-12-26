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
        Schema::table('live_classes', function (Blueprint $table) {
            $table->string('meeting_provider', 30)->default('custom')->after('instructor_id');
            $table->string('meeting_id', 100)->nullable()->after('join_url');
            $table->string('meeting_password', 100)->nullable()->after('meeting_id');
            $table->text('start_url')->nullable()->after('meeting_password');
            $table->json('meeting_meta')->nullable()->after('recording_video_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('live_classes', function (Blueprint $table) {
            $table->dropColumn([
                'meeting_provider',
                'meeting_id',
                'meeting_password',
                'start_url',
                'meeting_meta',
            ]);
        });
    }
};
