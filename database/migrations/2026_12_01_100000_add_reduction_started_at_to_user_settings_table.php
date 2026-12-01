<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->dateTime('reduction_started_at')->nullable()->after('limit_suggestion_snoozed_until');
        });

        // Bestehende Konten behalten ihren bisherigen Verlauf: Start = Kontoanlage.
        DB::table('user_settings')
            ->whereNull('reduction_started_at')
            ->update([
                'reduction_started_at' => DB::raw('(select users.created_at from users where users.id = user_settings.user_id)'),
            ]);
    }

    public function down(): void
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->dropColumn('reduction_started_at');
        });
    }
};
