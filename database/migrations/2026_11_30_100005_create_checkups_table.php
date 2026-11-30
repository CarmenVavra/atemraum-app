<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checkups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->string('description', 255)->nullable();
            $table->date('due_date')->nullable();
            $table->date('done_at')->nullable();
            $table->boolean('reminder_set')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('doctor_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('question', 500);
            $table->boolean('done')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_questions');
        Schema::dropIfExists('checkups');
    }
};
