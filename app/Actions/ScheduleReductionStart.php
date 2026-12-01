<?php

namespace App\Actions;

use App\Models\User;
use App\Models\UserSetting;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Legt fest, ab wann die Reduktion zählt: sofort, ab einem späteren Tag (00:00 Uhr)
 * oder – mit null – zurück in die Vorbereitung. Erfasste Daten bleiben immer erhalten.
 */
class ScheduleReductionStart
{
    public function handle(User $user, ?string $date, CarbonInterface $now): UserSetting
    {
        $settings = $user->setting();
        $now = CarbonImmutable::parse($now);

        $start = match (true) {
            $date === null || $date === $now->toDateString() => $now,
            default => CarbonImmutable::parse($date, $now->getTimezone())->startOfDay(),
        };
        $settings->reduction_started_at = Carbon::instance($start);
        $settings->save();

        return $settings;
    }

    public function reset(User $user): UserSetting
    {
        $settings = $user->setting();
        $settings->reduction_started_at = null;
        $settings->save();

        return $settings;
    }
}
