<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $baseline_daily_cigarettes
 * @property float $pack_price
 * @property int $cigarettes_per_pack
 * @property int $daily_limit
 * @property string $wake_time
 * @property string $theme
 * @property bool $show_blood_pressure
 * @property Carbon|null $limit_suggestion_snoozed_until
 * @property Carbon|null $reduction_started_at
 */
class UserSetting extends Model
{
    public const HARD_DAY_BUFFER = 2;

    protected $fillable = [
        'baseline_daily_cigarettes',
        'pack_price',
        'cigarettes_per_pack',
        'daily_limit',
        'wake_time',
        'theme',
        'show_blood_pressure',
        'limit_suggestion_snoozed_until',
        'reduction_started_at',
    ];

    protected $attributes = [
        'baseline_daily_cigarettes' => 15,
        'pack_price' => 8.20,
        'cigarettes_per_pack' => 20,
        'daily_limit' => 12,
        'wake_time' => '07:00',
        'theme' => 'dark',
        'show_blood_pressure' => true,
    ];

    protected function casts(): array
    {
        return [
            'baseline_daily_cigarettes' => 'integer',
            'pack_price' => 'float',
            'cigarettes_per_pack' => 'integer',
            'daily_limit' => 'integer',
            'show_blood_pressure' => 'boolean',
            'limit_suggestion_snoozed_until' => 'date',
            'reduction_started_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pricePerCigarette(): float
    {
        return $this->cigarettes_per_pack > 0
            ? $this->pack_price / $this->cigarettes_per_pack
            : 0.0;
    }

    /**
     * Beginn der Reduktion – vorher werden weder Ersparnis noch Inseln gezählt.
     */
    public function reductionStart(): ?CarbonImmutable
    {
        return $this->reduction_started_at?->toImmutable();
    }

    /**
     * Läuft die Reduktion zum Zeitpunkt $now bereits (Start gesetzt und erreicht)?
     */
    public function reductionStarted(CarbonInterface $now): bool
    {
        return $this->reduction_started_at !== null && $this->reduction_started_at->lte($now);
    }
}
