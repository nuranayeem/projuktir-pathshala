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
        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('background_image')->nullable();
            $table->json('layout_data')->nullable();
            $table->boolean('is_default')->default(false);
            $table->string('page_orientation')->default('landscape'); // landscape or portrait
            $table->decimal('page_width', 8, 2)->default(279.1); // mm
            $table->decimal('page_height', 8, 2)->default(210.0); // mm
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_templates');
    }
};
