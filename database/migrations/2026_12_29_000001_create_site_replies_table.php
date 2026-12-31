<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* The answers to the messages of the website: app/Site/Reply.php */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_replies', function (Blueprint $table) {
            $table->id();
            $table->uuid('token')->unique(); // of the form, so two clicks do not send two emails
            $table->string('kind', 20); // the form: contact, seminar …
            $table->string('message_id', 40); // the message itself is in the database of the website
            $table->string('person'); // who gets it
            $table->string('email')->nullable();
            $table->text('quote')->nullable(); // what the person wrote
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete(); // empty: our team
            $table->string('sender_name');
            $table->foreignId('writer_id')->nullable()->constrained('users')->nullOnDelete(); // who was signed in
            $table->string('subject')->default('');
            $table->text('body')->nullable();
            $table->json('files');
            $table->string('status', 20); // draft, scheduled, sending, sent, failed
            $table->timestamp('send_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->text('problem')->nullable();
            $table->timestamps();
            $table->index(['kind', 'message_id']);
            $table->index(['status', 'send_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_replies');
    }
};
