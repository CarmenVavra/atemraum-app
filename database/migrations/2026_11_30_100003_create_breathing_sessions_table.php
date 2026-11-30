<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('breathing_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('planned_seconds');
            $table->unsignedSmallInteger('duration_seconds');
            $table->boolean('completed')->default(true);
            // calmer | unchanged | restless
            $table->string('feeling', 20)->nullable();
            $table->dateTime('started_at');
            $table->timestamps();

            $table->index(['user_id', 'started_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('breathing_sessions');
    }
};
