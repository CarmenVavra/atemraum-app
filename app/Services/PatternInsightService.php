<?php

namespace App\Services;

use App\Enums\SmokeTrigger;
use App\Models\SmokeLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Muster nach Tageszeit und Auslöser – beschreibend, ohne Bewertung.
 */
class PatternInsightService
{
    /** Zeitfenster der Heatmap: [Label, Startstunde, Endstunde) */
    public const SLOTS = [
        ['6–9', 6, 9],
        ['9–12', 9, 12],
        ['12–15', 12, 15],
        ['15–18', 15, 18],
        ['18–21', 18, 21],
        ['21–24', 21, 24],
    ];

    public const WEEKDAYS = ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];

    private const SLOT_PHRASES = [
        'morgens (6–9 Uhr)',
        'vormittags (9–12 Uhr)',
        'mittags (12–15 Uhr)',
        'nachmittags (15–18 Uhr)',
        'am frühen Abend (18–21 Uhr)',
        'spätabends (21–24 Uhr)',
    ];

    /**
     * Verlangen (geraucht, abgewehrt, aufgeschoben) je Wochentag × Zeitfenster der letzten N Tage.
     *
     * @return array{slots: list<string>, weekdays: list<string>, cells: list<list<int>>, max: int, peak: ?array{slot: int, label: string, count: int}}
     */
    public function heatmap(User $user, CarbonInterface $now, int $days = 7): array
    {
        $from = $this->countFrom($user, CarbonImmutable::parse($now)->subDays($days - 1)->startOfDay());

        $cells = array_fill(0, count(self::SLOTS), array_fill(0, 7, 0));
        $slotTotals = array_fill(0, count(self::SLOTS), 0);

        $user->smokeLogs()
            ->whereBetween('logged_at', [$from, $now])
            ->get(['logged_at'])
            ->each(function (SmokeLog $log) use (&$cells, &$slotTotals) {
                $slot = $this->slotIndex($log->logged_at->hour);
                if ($slot === null) {
                    return;
                }
                $cells[$slot][$log->logged_at->isoWeekday() - 1]++;
                $slotTotals[$slot]++;
            });

        $max = max(array_map('max', $cells));
        $peak = null;
        if (max($slotTotals) > 0) {
            $index = array_keys($slotTotals, max($slotTotals))[0];
            $peak = ['slot' => $index, 'label' => self::SLOT_PHRASES[$index], 'count' => $slotTotals[$index]];
        }

        return [
            'slots' => array_column(self::SLOTS, 0),
            'weekdays' => self::WEEKDAYS,
            'cells' => $cells,
            'max' => $max,
            'peak' => $peak,
        ];
    }

    /**
     * Heatmap-Stufe 0–4 relativ zum Maximum.
     */
    public function level(int $value, int $max): int
    {
        if ($value <= 0 || $max <= 0) {
            return 0;
        }

        return max(1, min(4, (int) ceil($value / $max * 4)));
    }

    public function slotIndex(int $hour): ?int
    {
        foreach (self::SLOTS as $i => [, $start, $end]) {
            if ($hour >= $start && $hour < $end) {
                return $i;
            }
        }

        return null;
    }

    /**
     * Verteilung der Auslöser (in Prozent) der letzten N Tage.
     *
     * @return array{items: list<array{key: string, label: string, count: int, percent: int, top: bool}>, total: int, top: ?array{key: string, label: string, percent: int, tip: string}}
     */
    public function triggerDistribution(User $user, CarbonInterface $now, int $days = 30): array
    {
        $from = $this->countFrom($user, CarbonImmutable::parse($now)->subDays($days - 1)->startOfDay());

        $counts = $user->smokeLogs()
            ->whereBetween('logged_at', [$from, $now])
            ->whereNotNull('trigger')
            ->selectRaw('`trigger` as trigger_key, count(*) as aggregate')
            ->groupBy('trigger_key')
            ->pluck('aggregate', 'trigger_key')
            ->map(fn ($v) => (int) $v);

        $total = (int) $counts->sum();
        $maxCount = $total > 0 ? $counts->max() : 0;

        $items = [];
        foreach (SmokeTrigger::cases() as $trigger) {
            $count = (int) ($counts[$trigger->value] ?? 0);
            if ($trigger === SmokeTrigger::Other && $count === 0) {
                continue;
            }
            $items[] = [
                'key' => $trigger->value,
                'label' => $trigger->label(),
                'count' => $count,
                'percent' => $total > 0 ? (int) round($count / $total * 100) : 0,
                'top' => $total > 0 && $count === $maxCount,
            ];
        }

        usort($items, fn ($a, $b) => $b['count'] <=> $a['count']);

        $top = null;
        if ($total > 0) {
            $first = SmokeTrigger::from($items[0]['key']);
            $top = ['key' => $first->value, 'label' => $first->label(), 'percent' => $items[0]['percent'], 'tip' => $first->tip()];
        }

        return ['items' => $items, 'total' => $total, 'top' => $top];
    }

    /**
     * Ruhiger Hinweissatz zur Heatmap.
     */
    /**
     * Muster zählen erst ab dem Tag des Reduktionsstarts; Einträge davor bleiben gespeichert, fließen aber nicht ein.
     */
    private function countFrom(User $user, CarbonImmutable $from): CarbonImmutable
    {
        $start = $user->setting()->reductionStart()?->startOfDay();

        return $start !== null && $start->greaterThan($from) ? $start : $from;
    }

    public function heatmapSummary(?array $peak): string
    {
        if ($peak === null) {
            return 'Noch keine Einträge in den letzten 7 Tagen. Muster zeigen sich mit der Zeit – ganz ohne Druck.';
        }

        return 'Am häufigsten meldet sich das Verlangen '.$peak['label'].'. Gut zu wissen – dort lohnt sich ein Plan.';
    }
}
