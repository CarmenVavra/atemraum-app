<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $planned_seconds
 * @property int $duration_seconds
 * @property bool $completed
 * @property string|null $feeling
 * @property Carbon $started_at
 */
class BreathingSession extends Model
{
    public const FEELINGS = ['calmer', 'unchanged', 'restless'];

    protected $fillable = ['planned_seconds', 'duration_seconds', 'completed', 'feeling', 'started_at'];

    protected function casts(): array
    {
        return [
            'planned_seconds' => 'integer',
            'duration_seconds' => 'integer',
            'completed' => 'boolean',
            'started_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
