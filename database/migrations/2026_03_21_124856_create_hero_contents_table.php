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
        Schema::create('hero_contents', function (Blueprint $table) {
            $table->id();
            $table->string('title_part1')->nullable(); // e.g. "architecte de la tech"
            $table->string('title_part2')->nullable(); // e.g. "L'avenir de la digitalisation..."
            $table->text('subtitle')->nullable();
            $table->string('video_path')->nullable();
            $table->string('ticker_badge')->nullable(); // e.g. "Logiciel de paie"
            $table->text('ticker_text')->nullable(); // scrolling text
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_contents');
    }
};
