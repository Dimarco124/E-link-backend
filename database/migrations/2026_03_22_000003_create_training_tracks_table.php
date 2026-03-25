<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_tracks', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->nullable(); // e.g. "Cursus Avancé"
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('target_audience')->nullable();
            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->integer('order_index')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_tracks');
    }
};
