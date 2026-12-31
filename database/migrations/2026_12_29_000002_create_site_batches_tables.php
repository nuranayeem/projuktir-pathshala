<?php

use App\Site\Roll;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/* The batches of the courses and the roll numbers of the students: app/Site/Batch.php and app/Site/Roll.php */
return new class extends Migration
{
    public function up(): void
    {
        // "WEB" of WEB-05. A course without a code has no batches yet
        Schema::create('site_course_codes', function (Blueprint $table) {
            $table->foreignId('course_id')->primary()->constrained()->cascadeOnDelete();
            $table->string('code', 8)->unique();
            $table->unsignedInteger('last_number')->default(0); // of its batches
            $table->timestamps();
        });

        Schema::create('site_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('number');
            $table->string('name', 20)->unique(); // WEB-05
            $table->string('mode', 10); // online, offline
            $table->string('status', 10); // draft, upcoming, open. Running and finished come from the dates
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->json('days'); // of the classes: 0 is Sunday
            $table->string('time_from', 5)->nullable(); // 20:30
            $table->string('time_to', 5)->nullable();
            $table->unsignedInteger('seats')->nullable(); // empty: no limit
            $table->boolean('has_next')->default(false); // the draft of the next batch was made
            $table->timestamps();
            $table->unique(['course_id', 'number']);
        });

        // A student is in one batch of a course
        Schema::create('site_batch_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('site_batches')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'course_id']);
        });

        // The row stays when the student is deleted: nobody else gets the number
        Schema::create('site_rolls', function (Blueprint $table) {
            $table->unsignedInteger('serial')->primary();
            $table->string('roll', 20)->unique(); // PPI-12260026
            $table->unsignedBigInteger('user_id')->unique();
            $table->timestamps();
        });
        Schema::create('site_numbers', function (Blueprint $table) {
            $table->string('name', 20)->primary();
            $table->unsignedInteger('last')->default(0);
        });
        DB::table('site_numbers')->insert(['name' => 'roll', 'last' => 0]);

        Roll::giveMissing(); // the students we have, who came first gets the first one
    }

    public function down(): void
    {
        foreach (['site_numbers', 'site_rolls', 'site_batch_students', 'site_batches', 'site_course_codes'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
