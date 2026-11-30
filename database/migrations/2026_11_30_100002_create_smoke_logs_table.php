<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smoke_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // smoked | resisted | postponed_success
            $table->string('type', 20);
            // stress | coffee_routine | break | boredom | social | other
            $table->string('trigger', 20)->nullable();
            $table->unsignedTinyInteger('intensity')->nullable();
            $table->unsignedSmallInteger('delay_minutes')->nullable();
            $table->dateTime('logged_at');
            $table->timestamps();

            $table->index(['user_id', 'logged_at']);
            $table->index(['user_id', 'type', 'logged_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smoke_logs');
    }
};
