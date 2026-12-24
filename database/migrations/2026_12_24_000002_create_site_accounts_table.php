<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Which user belongs to which account of the website */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_accounts', function (Blueprint $table) {
            $table->string('website_id', 40)->primary();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_accounts');
    }
};
