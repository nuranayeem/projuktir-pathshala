<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* NID or passport, and the TIN, WhatsApp, address and video link of a new teacher: app/Site/TeacherForm.php */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_teacher_forms', function (Blueprint $table) {
            $table->string('id_type', 10)->default('nid')->after('full_name'); // the number is in "nid" for both
            $table->text('details')->nullable()->after('nid'); // encrypted
        });
    }

    public function down(): void
    {
        Schema::table('site_teacher_forms', fn (Blueprint $table) => $table->dropColumn(['id_type', 'details']));
    }
};
