<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Legt für neue Konten ruhige Standardwerte an: Einstellungen,
 * Beispiel-Zeitfenster und typische Vorsorge-Themen 50+.
 */
class SetUpNewUser
{
    public function handle(User $user): void
    {
        DB::transaction(function () use ($user) {
            $user->setting();

            if (! $user->smokeFreeWindows()->exists()) {
                $user->smokeFreeWindows()->createMany([
                    ['label' => 'Morgens nach dem Aufstehen', 'after_wake_minutes' => 30, 'weekdays' => [1, 2, 3, 4, 5, 6, 7], 'is_active' => true],
                    ['label' => 'Vormittags', 'start_time' => '09:00', 'end_time' => '12:00', 'weekdays' => [1, 2, 3, 4, 5], 'is_active' => false],
                    ['label' => 'Abends ab 20:00', 'start_time' => '20:00', 'end_time' => null, 'weekdays' => [1, 2, 3, 4, 5, 6, 7], 'is_active' => false],
                ]);
            }

            if (! $user->checkups()->exists()) {
                $user->checkups()->createMany([
                    ['title' => 'Lunge', 'description' => 'Lungenfunktionstest · Hausarzt'],
                    ['title' => 'Herz-Kreislauf', 'description' => 'Blutdruck-Check & EKG'],
                    ['title' => 'Blutbild', 'description' => 'Routinekontrolle'],
                    ['title' => 'Zahnarzt', 'description' => 'Kontrolle inkl. Mundschleimhaut'],
                ]);
            }
        });
    }
}
