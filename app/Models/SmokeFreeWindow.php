<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $label
 * @property int|null $after_wake_minutes
 * @property string|null $start_time
 * @property string|null $end_time
 * @property list<int> $weekdays
 * @property bool $is_active
 */
class SmokeFreeWindow extends Model
{
    private const WEEKDAY_SHORT = [1 => 'Mo', 2 => 'Di', 3 => 'Mi', 4 => 'Do', 5 => 'Fr', 6 => 'Sa', 7 => 'So'];

    protected $fillable = ['label', 'after_wake_minutes', 'start_time', 'end_time', 'weekdays', 'is_active'];

    protected function casts(): array
    {
        return [
            'after_wake_minutes' => 'integer',
            'weekdays' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appliesOn(CarbonInterface $date): bool
    {
        return in_array($date->isoWeekday(), array_map('intval', $this->weekdays ?? []), true);
    }

    /**
     * Konkreter Zeitraum dieses Fensters an einem Tag.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public function rangeOn(CarbonInterface $date, string $wakeTime): array
    {
        $day = CarbonImmutable::parse($date->toDateString(), $date->getTimezone());

        if ($this->after_wake_minutes !== null) {
            $start = $day->setTimeFromTimeString($wakeTime);

            return [$start, $start->addMinutes($this->after_wake_minutes)];
        }

        $start = $day->setTimeFromTimeString($this->start_time ?? '00:00');
        $end = $this->end_time !== null
            ? $day->setTimeFromTimeString($this->end_time)
            : $day->endOfDay();

        return [$start, $end];
    }

    /**
     * Kurze, ruhige Beschreibung für die UI, z. B. „09:00–12:00 · Mo–Fr“.
     */
    public function description(): string
    {
        $time = match (true) {
            $this->after_wake_minutes !== null => "Erste {$this->after_wake_minutes} Minuten",
            $this->end_time === null => 'bis zum Schlafengehen',
            default => "{$this->start_time}–{$this->end_time}",
        };

        return $time.' · '.$this->weekdayLabel();
    }

    public function weekdayLabel(): string
    {
        $days = array_map('intval', $this->weekdays ?? []);
        sort($days);

        if ($days === [1, 2, 3, 4, 5, 6, 7]) {
            return 'täglich';
        }
        if ($days === [1, 2, 3, 4, 5]) {
            return 'Mo–Fr';
        }
        if ($days === [6, 7]) {
            return 'Wochenende';
        }

        return implode(', ', array_map(fn (int $d) => self::WEEKDAY_SHORT[$d] ?? '', $days));
    }
}
