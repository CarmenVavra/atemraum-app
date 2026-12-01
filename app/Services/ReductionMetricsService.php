<?php

namespace App\Services;

use App\Enums\SmokeLogType;
use App\Models\RewardGoal;
use App\Models\User;
use App\Models\UserSetting;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Tages-Korridor, Einsparungen, geschätzte gewonnene Zeit und Wunsch-Töpfe.
 */
class ReductionMetricsService
{
    /** Richtwert: 5 Minuten „Zeit für dich“ je ausgelassener Zigarette (Schätzwert). */
    public const MINUTES_PER_AVOIDED_CIGARETTE = 5;

    public function __construct(private readonly SmokeFreeWindowService $windows) {}

    /**
     * @return array{smoked: int, avoided: int, resets: int}
     */
    public function countsForDay(User $user, CarbonInterface $date): array
    {
        $day = CarbonImmutable::parse($date);
        $range = [$day->startOfDay(), $day->endOfDay()];

        $byType = $user->smokeLogs()
            ->whereBetween('logged_at', $range)
            ->selectRaw('type, count(*) as aggregate')
            ->groupBy('type')
            ->pluck('aggregate', 'type');

        return [
            'smoked' => (int) ($byType[SmokeLogType::Smoked->value] ?? 0),
            'avoided' => (int) ($byType[SmokeLogType::Resisted->value] ?? 0)
                + (int) ($byType[SmokeLogType::PostponedSuccess->value] ?? 0),
            'resets' => $user->breathingSessions()
                ->whereBetween('started_at', $range)
                ->where('completed', true)
                ->count(),
        ];
    }

    /**
     * Tages-Korridor inklusive sanftem Puffer und ruhiger Meldung.
     *
     * @return array<string, mixed>
     */
    public function corridor(User $user, CarbonInterface $now): array
    {
        $settings = $user->setting();
        $status = $user->dayStatusFor($now);
        $counts = $this->countsForDay($user, $now);

        $limit = max(1, $settings->daily_limit);
        $buffer = $status->hard_day ? UserSetting::HARD_DAY_BUFFER : 0;
        $scale = $limit + $buffer;
        $count = $counts['smoked'];

        $mode = match (true) {
            $status->smoke_free_day => 'smoke_free',
            $status->hard_day => 'hard',
            default => 'gentle',
        };

        $dayProgress = max(0.03, min(1.0, ($now->hour + $now->minute / 60 - 6) / 16));

        return [
            'mode' => $mode,
            'badge' => $this->badge($status->hard_day, $status->smoke_free_day),
            'hard_day' => $status->hard_day,
            'smoke_free_day' => $status->smoke_free_day,
            'count' => $count,
            'limit' => $limit,
            'buffer' => $buffer,
            'scale' => max($scale, $count),
            'avoided' => $counts['avoided'],
            'resets' => $counts['resets'],
            'day_progress' => $dayProgress,
            'message' => $this->corridorMessage($count, $limit, $buffer, $status->smoke_free_day, $dayProgress),
        ];
    }

    public function badge(bool $hardDay, bool $smokeFreeDay): string
    {
        return match (true) {
            $smokeFreeDay && $hardDay => 'Rauchfreier Tag · Puffer',
            $smokeFreeDay => 'Rauchfreier Tag',
            $hardDay => 'Schwerer Tag · Puffer',
            default => 'Sanfte Reduktion',
        };
    }

    public function corridorMessage(int $count, int $limit, int $buffer, bool $smokeFreeDay, float $dayProgress): string
    {
        if ($smokeFreeDay) {
            return 'Schon '.(int) round($dayProgress * 100).' % des Tages geschafft – Schritt für Schritt.';
        }

        if ($buffer > 0) {
            return $count <= $limit
                ? 'Sanfter Puffer aktiv: bis zu '.($limit + $buffer).' sind heute in Ordnung.'
                : 'Schwerer Tag – du machst das gut. Der Puffer ist für dich da.';
        }

        return match (true) {
            $count < $limit => 'Noch '.($limit - $count).' im Korridor – du bestimmst das Tempo.',
            $count === $limit => 'Korridor erreicht. Ein kurzer Aufschub kann jetzt gut tun.',
            default => 'Heute etwas mehr – das ist okay. Morgen ist ein neuer Tag.',
        };
    }

    public function savedForDay(UserSetting $settings, int $smoked): float
    {
        return max(0, $settings->baseline_daily_cigarettes - $smoked) * $settings->pricePerCigarette();
    }

    /**
     * Gesamtbilanz über alle aktiven Tage (Tage, an denen die App genutzt wurde).
     *
     * @return array{active_days: int, cigarettes_avoided: int, money_saved: float, minutes_gained: int, saved_today: float}
     */
    public function totals(User $user, CarbonInterface $now): array
    {
        $settings = $user->setting();
        if (! $settings->reductionStarted($now)) {
            return ['active_days' => 0, 'cigarettes_avoided' => 0, 'money_saved' => 0.0, 'minutes_gained' => 0, 'saved_today' => 0.0];
        }

        $activeDates = $this->windows->activeDates($user, $now);
        $today = $now->toDateString();
        if (! $activeDates->contains($today)) {
            $activeDates->push($today);
        }

        // Nur Zigaretten ab dem Reduktionsstart zählen – vorher war Vorbereitung.
        $smokedPerDay = $user->smokeLogs()->smoked()
            ->where('logged_at', '>=', $settings->reductionStart())
            ->where('logged_at', '<=', CarbonImmutable::parse($now)->endOfDay())
            ->pluck('logged_at')
            ->map(fn ($t) => CarbonImmutable::parse($t)->toDateString())
            ->countBy();

        $avoided = 0;
        foreach ($activeDates as $date) {
            $avoided += max(0, $settings->baseline_daily_cigarettes - (int) ($smokedPerDay[$date] ?? 0));
        }

        return [
            'active_days' => $activeDates->count(),
            'cigarettes_avoided' => $avoided,
            'money_saved' => round($avoided * $settings->pricePerCigarette(), 2),
            'minutes_gained' => $avoided * self::MINUTES_PER_AVOIDED_CIGARETTE,
            'saved_today' => round($this->savedForDay($settings, (int) ($smokedPerDay[$today] ?? 0)), 2),
        ];
    }

    /**
     * Wunsch-Töpfe nach Priorität füllen: das Gesparte fließt zuerst in den obersten Topf.
     *
     * @return list<array{id: int, title: string, target: float, saved: float, percent: int, active: bool, position: int}>
     */
    public function goalProgress(User $user, CarbonInterface $now): array
    {
        $pool = $this->totals($user, $now)['money_saved'];
        $goals = $user->rewardGoals()->get();
        $result = [];

        foreach ($goals->values() as $index => $goal) {
            /** @var RewardGoal $goal */
            $base = min($goal->target_amount, $goal->initial_amount);
            $fromPool = min(max(0, $goal->target_amount - $base), $pool);
            $pool -= $fromPool;
            $saved = round($base + $fromPool, 2);

            $result[] = [
                'id' => $goal->id,
                'title' => $goal->title,
                'target' => $goal->target_amount,
                'saved' => $saved,
                'percent' => $goal->target_amount > 0 ? (int) floor($saved / $goal->target_amount * 100) : 0,
                'active' => $index === 0,
                'position' => $goal->position,
            ];
        }

        return $result;
    }

    /**
     * Sanfter Vorschlag für ein neues Tageslimit – nur wenn es zuletzt gut lief.
     */
    public function limitSuggestion(User $user, CarbonInterface $now): ?int
    {
        $settings = $user->setting();
        $limit = $settings->daily_limit;

        if ($limit <= 1 || ! $settings->reductionStarted($now)) {
            return null;
        }
        if ($settings->limit_suggestion_snoozed_until !== null && $settings->limit_suggestion_snoozed_until->gte($now->copy()->startOfDay())) {
            return null;
        }

        $from = CarbonImmutable::parse($now)->subDays(7)->startOfDay();
        $to = CarbonImmutable::parse($now)->subDay()->endOfDay();

        $activeDays = $this->windows->activeDates($user, $to)
            ->filter(fn (string $d) => $d >= $from->toDateString());

        if ($activeDays->count() < 3) {
            return null;
        }

        $smoked = $user->smokeLogs()->smoked()->whereBetween('logged_at', [$from, $to])->count();
        $average = $smoked / $activeDays->count();

        return $average <= $limit ? $limit - 1 : null;
    }

    public static function formatEuro(float $amount): string
    {
        return number_format($amount, 2, ',', '.').' €';
    }
}
