<?php

namespace App\Models;

use App\Enums\SmokeLogType;
use App\Enums\SmokeTrigger;
use Database\Factories\SmokeLogFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property SmokeLogType $type
 * @property SmokeTrigger|null $trigger
 * @property int|null $intensity
 * @property int|null $delay_minutes
 * @property Carbon $logged_at
 */
class SmokeLog extends Model
{
    /** @use HasFactory<SmokeLogFactory> */
    use HasFactory;

    protected $fillable = ['type', 'trigger', 'intensity', 'delay_minutes', 'logged_at'];

    protected function casts(): array
    {
        return [
            'type' => SmokeLogType::class,
            'trigger' => SmokeTrigger::class,
            'intensity' => 'integer',
            'delay_minutes' => 'integer',
            'logged_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @param Builder<SmokeLog> $query */
    public function scopeSmoked(Builder $query): void
    {
        $query->where('type', SmokeLogType::Smoked->value);
    }

    /** @param Builder<SmokeLog> $query */
    public function scopeAvoided(Builder $query): void
    {
        $query->whereIn('type', [SmokeLogType::Resisted->value, SmokeLogType::PostponedSuccess->value]);
    }
}
