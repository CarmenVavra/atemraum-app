<?php

namespace App\Services;

use App\Models\User;
use Carbon\CarbonInterface;

/**
 * Bündelt alle Werte für den Bildschirm „Heute“ – für die Blade-View und als JSON nach jeder Aktion.
 */
class TodayOverviewService
{
    public function __construct(
        private readonly SmokeFreeWindowService $windows,
        private readonly ReductionMetricsService $metrics,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function summary(User $user, CarbonInterface $now): array
    {
        $settings = $user->setting();
        $minutes = $this->windows->currentSmokeFreeMinutes($user, $now);
        $totals = $this->metrics->totals($user, $now);
        $goals = $this->metrics->goalProgress($user, $now);
        $vital = $user->vitalLogs()->whereDate('date', $now->toDateString())->first();

        return [
            'now' => $now->toIso8601String(),
            'reduction' => [
                'started' => $settings->reductionStarted($now),
                'starts_at' => $settings->reductionStart()?->toIso8601String(),
            ],
            'corridor' => $this->metrics->corridor($user, $now),
            'island' => [
                'since' => $this->windows->islandSince($user, $now)?->toIso8601String(),
                'minutes' => $minutes,
                'name' => $this->windows->islandName($this->windows->islandEnd($now)->subMinute()),
                'ends_at' => $this->windows->islandEnd($now)->format('H:i'),
                'next_milestone' => $this->windows->nextMilestone($minutes),
                'progress' => $this->windows->milestoneProgress($minutes),
            ],
            'windows' => $this->windows->windowsForDay($user, $now),
            'savings' => [
                'today' => $totals['saved_today'],
                'total' => $totals['money_saved'],
                'minutes_gained' => $totals['minutes_gained'],
                'cigarettes_avoided' => $totals['cigarettes_avoided'],
            ],
            'goal' => $goals[0] ?? null,
            'checkin' => [
                'sleep_quality' => $vital?->sleep_quality,
                'energy_level' => $vital?->energy_level,
                'breathing_comfort' => $vital?->breathing_comfort,
            ],
        ];
    }
}
