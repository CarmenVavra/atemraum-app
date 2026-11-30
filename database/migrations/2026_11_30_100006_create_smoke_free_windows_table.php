<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smoke_free_windows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 80);
            // Entweder relativ zum Aufstehen (z. B. erste 30 Minuten) …
            $table->unsignedSmallInteger('after_wake_minutes')->nullable();
            // … oder feste Uhrzeiten (end_time null = bis Mitternacht / Schlafengehen)
            $table->string('start_time', 5)->nullable();
            $table->string('end_time', 5)->nullable();
            // ISO-Wochentage 1 (Mo) bis 7 (So)
            $table->json('weekdays');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smoke_free_windows');
    }
};
