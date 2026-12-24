<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* What the website (Next.js) needs and EduEx has no field for: English texts, months … */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_details', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // a key of config/site.php
            $table->unsignedBigInteger('item_id');
            $table->json('data');
            $table->timestamps();
            $table->unique(['type', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_details');
    }
};
