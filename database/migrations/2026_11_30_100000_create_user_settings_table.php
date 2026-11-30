<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('baseline_daily_cigarettes')->default(15);
            $table->decimal('pack_price', 6, 2)->default(8.20);
            $table->unsignedSmallInteger('cigarettes_per_pack')->default(20);
            $table->unsignedSmallInteger('daily_limit')->default(12);
            $table->string('wake_time', 5)->default('07:00');
            $table->string('theme', 10)->default('dark');
            $table->boolean('show_blood_pressure')->default(true);
            $table->date('limit_suggestion_snoozed_until')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
