<?php

namespace App\Services;

use App\Models\User;
use App\Models\VitalLog;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Verlauf und Kennzahlen aus dem 50+ Vital-Check-in.
 */
class VitalInsightService
{
    public const SERIES = [
        'sleep_quality' => 'Schlaf',
        'energy_level' => 'Energie',
        'breathing_comfort' => 'Atemgefühl',
    ];

    /**
     * Tageswerte der letzten N Tage (älteste zuerst, null = kein Eintrag) plus Durchschnitt.
     *
     * @return array<string, array{label: string, values: list<int|null>, average: float|null}>
     */
    public function series(User $user, CarbonInterface $now, int $days): array
    {
        $now = CarbonImmutable::parse($now);
        $logs = $user->vitalLogs()
            ->whereBetween('date', [$now->subDays($days - 1)->toDateString(), $now->toDateString()])
            ->get()
            ->keyBy(fn (VitalLog $log) => $log->date->toDateString());

        $out = [];
        foreach (self::SERIES as $field => $label) {
            $values = [];
            for ($i = $days - 1; $i >= 0; $i--) {
                $values[] = $logs->get($now->subDays($i)->toDateString())?->{$field};
            }
            $present = array_values(array_filter($values, fn ($v) => $v !== null));
            $out[$field] = [
                'label' => $label,
                'values' => $values,
                'average' => $present === [] ? null : round(array_sum($present) / count($present), 1),
            ];
        }

        return $out;
    }

    /**
     * Letzte Blutdruck-/Pulswerte und kleiner Verlauf (max. 14 Messungen).
     *
     * @return array{latest: ?array{systolic: ?int, diastolic: ?int, pulse: ?int, date: string}, systolic: list<int>, diastolic: list<int>, pulse: list<int>}
     */
    public function bloodPressure(User $user): array
    {
        $logs = $user->vitalLogs()
            ->where(fn ($q) => $q->whereNotNull('systolic_bp')->orWhereNotNull('resting_heart_rate'))
            ->orderByDesc('date')
            ->limit(14)
            ->get()
            ->reverse()
            ->values();

        $latest = $logs->last();

        return [
            'latest' => $latest === null ? null : [
                'systolic' => $latest->systolic_bp,
                'diastolic' => $latest->diastolic_bp,
                'pulse' => $latest->resting_heart_rate,
                'date' => $latest->date->toDateString(),
            ],
            'systolic' => $logs->pluck('systolic_bp')->filter()->values()->all(),
            'diastolic' => $logs->pluck('diastolic_bp')->filter()->values()->all(),
            'pulse' => $logs->pluck('resting_heart_rate')->filter()->values()->all(),
        ];
    }

    /**
     * Ruhige Trend-Aussage: vergleicht erste und zweite Hälfte des Zeitraums.
     */
    public function trendSentence(array $series): string
    {
        $up = 0;
        $withData = 0;
        foreach ($series as $s) {
            $values = array_values(array_filter($s['values'], fn ($v) => $v !== null));
            if (count($values) < 4) {
                continue;
            }
            $withData++;
            $half = intdiv(count($values), 2);
            $first = array_sum(array_slice($values, 0, $half)) / $half;
            $second = array_sum(array_slice($values, $half)) / (count($values) - $half);
            if ($second >= $first) {
                $up++;
            }
        }

        return match (true) {
            $withData === 0 => 'Sobald du ein paar Tage eingecheckt hast, siehst du hier deinen Verlauf.',
            $up === $withData => 'Deine Linien zeigen stabil oder leicht nach oben. Kleine Schwankungen sind normal – der Trend zählt.',
            default => 'Kleine Schwankungen sind normal – dein Körper braucht Zeit. Der längere Trend zählt.',
        };
    }
}
