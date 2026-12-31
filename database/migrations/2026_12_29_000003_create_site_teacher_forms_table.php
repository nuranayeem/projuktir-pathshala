<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* What a new teacher sends before the approval: app/Site/TeacherForm.php */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_teacher_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('full_name');
            $table->text('nid'); // encrypted
            $table->json('files'); // [{ title, name, path, size }], on the private disk
            $table->timestamp('sent_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_teacher_forms');
    }
};
