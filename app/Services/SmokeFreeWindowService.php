<?php

namespace App\Services;

use App\Models\SmokeFreeWindow;
use App\Models\SmokeLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Rauchfreie Inseln & Zeitfenster: aktuelle rauchfreie Spanne, Etappenziele,
 * Zeit bis zur ersten Zigarette, rauchfreie Tage und frei definierte Fenster.
 */
class SmokeFreeWindowService
{
    /** Etappenziele in Minuten: 20 Min., 1, 2, 3, 4, 6, 8, 12, 24 Std. */
    public const MILESTONES = [20, 60, 120, 180, 240, 360, 480, 720, 1440];

    /** Tagesband 06–22 Uhr; eine Lücke ab 90 Min. gilt als Insel. */
    public const BAND_START_HOUR = 6;

    public const BAND_END_HOUR = 22;

    public const MIN_ISLAND_MINUTES = 90;

    public function lastSmokedAt(User $user, CarbonInterface $now): ?CarbonImmutable
    {
        $log = $user->smokeLogs()->smoked()
            ->where('logged_at', '<=', $now)
            ->latest('logged_at')
            ->first();

        return $log?->logged_at->toImmutable();
    }

    /**
     * Beginn der aktuellen rauchfreien Spanne: letzte Zigarette, frühestens der Reduktionsstart.
     * Null, solange die Reduktion noch nicht gestartet ist.
     */
    public function islandSince(User $user, CarbonInterface $now): ?CarbonImmutable
    {
        $settings = $user->setting();
        if (! $settings->reductionStarted($now)) {
            return null;
        }

        $start = $settings->reductionStart();
        $last = $this->lastSmokedAt($user, $now);

        return $last !== null && $last->greaterThan($start) ? $last : $start;
    }

    /**
     * Gehört der Kalendertag schon zur Reduktion (Start an oder vor diesem Tag)?
     */
    public function dayIsTracked(User $user, CarbonInterface $date): bool
    {
        $start = $user->setting()->reductionStart();

        return $start !== null && $start->toDateString() <= $date->toDateString();
    }

    /**
     * Minuten seit der letzten Zigarette (bzw. seit dem Reduktionsstart; vorher 0).
     */
    public function currentSmokeFreeMinutes(User $user, CarbonInterface $now): int
    {
        $since = $this->islandSince($user, $now);

        return $since === null ? 0 : max(0, (int) floor($since->diffInMinutes($now, true)));
    }

    /**
     * Inselname nach Uhrzeit.
     */
    public function islandName(CarbonInterface $now): string
    {
        $hour = $now->hour;

        return match (true) {
            $hour < 9 && $hour >= 5 => 'Morgen-Insel',
            $hour >= 9 && $hour < 12 => 'Vormittags-Insel',
            $hour >= 12 && $hour < 17 => 'Nachmittags-Insel',
            $hour >= 17 && $hour < 22 => 'Abend-Insel',
            default => 'Nacht-Insel',
        };
    }

    /**
     * Ende der aktuellen Insel: Grenze des Tagesabschnitts, mindestens 30 Minuten entfernt.
     */
    public function islandEnd(CarbonInterface $now): CarbonImmutable
    {
        $now = CarbonImmutable::parse($now);
        $boundaries = [9, 12, 17, 22];
        foreach ($boundaries as $hour) {
            $candidate = $now->setTime($hour, 0);
            if ($candidate->greaterThanOrEqualTo($now->addMinutes(30))) {
                return $candidate;
            }
        }

        // Nacht-Insel endet am Morgen um 06:00
        $morning = $now->setTime(6, 0);

        return $morning->greaterThanOrEqualTo($now->addMinutes(30)) ? $morning : $morning->addDay();
    }

    /**
     * Nächstes Etappenziel in Minuten (über 24 Std. hinaus in ganzen Tagen).
     */
    public function nextMilestone(int $minutes): int
    {
        foreach (self::MILESTONES as $milestone) {
            if ($minutes < $milestone) {
                return $milestone;
            }
        }

        return (intdiv($minutes, 1440) + 1) * 1440;
    }

    public function milestoneProgress(int $minutes): float
    {
        return min(1.0, $minutes / max(1, $this->nextMilestone($minutes)));
    }

    /**
     * Minuten zwischen Aufstehen und erster Zigarette an einem Tag (null = keine Zigarette).
     */
    public function minutesToFirstCigarette(User $user, CarbonInterface $date): ?int
    {
        $wake = CarbonImmutable::parse($date->toDateString().' '.$user->setting()->wake_time, $date->getTimezone());

        $first = $user->smokeLogs()->smoked()
            ->whereBetween('logged_at', [$wake->startOfDay(), $wake->endOfDay()])
            ->orderBy('logged_at')
            ->first();

        if ($first === null) {
            return null;
        }

        return max(0, (int) $wake->diffInMinutes($first->logged_at, false));
    }

    /**
     * Wochen-Durchschnitt der Zeit bis zur ersten Zigarette, älteste Woche zuerst.
     *
     * @return list<int|null>
     */
    public function firstCigaretteTrend(User $user, CarbonInterface $now, int $weeks = 8): array
    {
        $now = CarbonImmutable::parse($now);
        $from = $now->subDays($weeks * 7 - 1)->startOfDay();
        $wake = $user->setting()->wake_time;

        /** @var Collection<string, SmokeLog> $firstPerDay */
        $firstPerDay = $user->smokeLogs()->smoked()
            ->whereBetween('logged_at', [$from, $now])
            ->orderBy('logged_at')
            ->get()
            ->groupBy(fn (SmokeLog $log) => $log->logged_at->toDateString())
            ->map(fn (Collection $logs) => $logs->first());

        $result = [];
        for ($w = $weeks - 1; $w >= 0; $w--) {
            $values = [];
            for ($d = 0; $d < 7; $d++) {
                $day = $now->subDays($w * 7 + $d);
                $log = $firstPerDay->get($day->toDateString());
                if ($log !== null) {
                    $wakeAt = CarbonImmutable::parse($day->toDateString().' '.$wake, $day->getTimezone());
                    $values[] = max(0, (int) $wakeAt->diffInMinutes($log->logged_at, false));
                }
            }
            $result[] = $values === [] ? null : (int) round(array_sum($values) / count($values));
        }

        return $result;
    }

    /**
     * Abgeschlossene Tage (vor heute), an denen die App genutzt und nicht geraucht wurde.
     */
    public function smokeFreeDaysCount(User $user, CarbonInterface $now): int
    {
        $today = $now->toDateString();

        $smokedDays = $user->smokeLogs()->smoked()
            ->where('logged_at', '<', CarbonImmutable::parse($now)->startOfDay())
            ->pluck('logged_at')
            ->map(fn ($d) => CarbonImmutable::parse($d)->toDateString())
            ->unique();

        return $this->activeDates($user, $now)
            ->filter(fn (string $date) => $date < $today && ! $smokedDays->contains($date))
            ->count();
    }

    /**
     * Alle Kalendertage seit dem Reduktionsstart, an denen die Person die App aktiv genutzt hat.
     *
     * @return Collection<int, string>
     */
    public function activeDates(User $user, CarbonInterface $now): Collection
    {
        $settings = $user->setting();
        if (! $settings->reductionStarted($now)) {
            return collect();
        }

        $startDate = $settings->reductionStart()?->toDateString() ?? $now->toDateString();
        $toDate = fn ($value) => CarbonImmutable::parse($value)->toDateString();
        $until = CarbonImmutable::parse($now)->endOfDay();

        return collect()
            ->merge($user->smokeLogs()->where('logged_at', '<=', $until)->pluck('logged_at')->map($toDate))
            ->merge($user->breathingSessions()->where('started_at', '<=', $until)->pluck('started_at')->map($toDate))
            ->merge($user->vitalLogs()->where('date', '<=', $until->toDateString())->pluck('date')->map($toDate))
            ->merge($user->dayStatuses()->where('date', '<=', $until->toDateString())->pluck('date')->map($toDate))
            ->filter(fn (string $date) => $date >= $startDate)
            ->unique()
            ->sort()
            ->values();
    }

    /**
     * Tagesband (06–22 Uhr) mit Zigaretten-Ticks und rauchfreien Inseln.
     *
     * @return array{ticks: list<int>, islands: list<array{start: int, end: int, minutes: int, longest: bool}>, longest: ?array{start: int, end: int, minutes: int, longest: bool}, span: int}
     */
    public function dayBand(User $user, CarbonInterface $date): array
    {
        $day = CarbonImmutable::parse($date->toDateString(), $date->getTimezone());
        $bandStart = $day->setTime(self::BAND_START_HOUR, 0);
        $bandEnd = $day->setTime(self::BAND_END_HOUR, 0);
        $span = (self::BAND_END_HOUR - self::BAND_START_HOUR) * 60;

        $ticks = $user->smokeLogs()->smoked()
            ->whereBetween('logged_at', [$bandStart, $bandEnd])
            ->orderBy('logged_at')
            ->pluck('logged_at')
            ->map(fn ($t) => (int) $bandStart->diffInMinutes(CarbonImmutable::parse($t), true))
            ->values()
            ->all();

        $points = array_merge([0], $ticks, [$span]);
        $islands = [];
        for ($i = 0; $i < count($points) - 1; $i++) {
            $gap = $points[$i + 1] - $points[$i];
            if ($gap >= self::MIN_ISLAND_MINUTES) {
                $islands[] = ['start' => $points[$i], 'end' => $points[$i + 1], 'minutes' => $gap, 'longest' => false];
            }
        }

        $longest = null;
        if ($islands !== []) {
            $maxIndex = array_keys(array_column($islands, 'minutes'), max(array_column($islands, 'minutes')))[0];
            $islands[$maxIndex]['longest'] = true;
            $longest = $islands[$maxIndex];
        }

        return ['ticks' => $ticks, 'islands' => $islands, 'longest' => $longest, 'span' => $span];
    }

    public function partOfDayLabel(int $minuteInBand): string
    {
        $hour = self::BAND_START_HOUR + intdiv($minuteInBand, 60);

        return match (true) {
            $hour < 9 => 'am Morgen',
            $hour < 12 => 'am Vormittag',
            $hour < 17 => 'am Nachmittag',
            default => 'am Abend',
        };
    }

    /**
     * Status der aktiven rauchfreien Zeitfenster für einen Tag.
     *
     * @return list<array{id: int, label: string, description: string, state: string, start: string, end: string}>
     */
    public function windowsForDay(User $user, CarbonInterface $now): array
    {
        $now = CarbonImmutable::parse($now);
        $wake = $user->setting()->wake_time;

        $smokedToday = $user->smokeLogs()->smoked()
            ->whereBetween('logged_at', [$now->startOfDay(), $now->endOfDay()])
            ->pluck('logged_at')
            ->map(fn ($t) => CarbonImmutable::parse($t));

        return $user->smokeFreeWindows()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->filter(fn (SmokeFreeWindow $w) => $w->appliesOn($now))
            ->map(function (SmokeFreeWindow $window) use ($now, $wake, $smokedToday) {
                [$start, $end] = $window->rangeOn($now, $wake);
                $smokedInside = $smokedToday->contains(fn (CarbonImmutable $t) => $t->betweenIncluded($start, $end));

                $state = match (true) {
                    $now->lessThan($start) => 'upcoming',
                    $now->lessThanOrEqualTo($end) => $smokedInside ? 'different' : 'running',
                    default => $smokedInside ? 'different' : 'kept',
                };

                return [
                    'id' => $window->id,
                    'label' => $window->label,
                    'description' => $window->description(),
                    'state' => $state,
                    'start' => $start->format('H:i'),
                    'end' => $end->format('H:i'),
                ];
            })
            ->values()
            ->all();
    }

    public static function formatDuration(int $minutes): string
    {
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        if ($h === 0) {
            return "{$m} Min.";
        }

        return sprintf('%d Std. %02d Min.', $h, $m);
    }
}
