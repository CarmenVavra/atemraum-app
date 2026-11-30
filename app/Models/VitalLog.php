<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $date
 * @property int|null $sleep_quality
 * @property int|null $energy_level
 * @property int|null $breathing_comfort
 * @property int|null $systolic_bp
 * @property int|null $diastolic_bp
 * @property int|null $resting_heart_rate
 * @property string|null $note
 */
class VitalLog extends Model
{
    protected $fillable = [
        'date',
        'sleep_quality',
        'energy_level',
        'breathing_comfort',
        'systolic_bp',
        'diastolic_bp',
        'resting_heart_rate',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'sleep_quality' => 'integer',
            'energy_level' => 'integer',
            'breathing_comfort' => 'integer',
            'systolic_bp' => 'integer',
            'diastolic_bp' => 'integer',
            'resting_heart_rate' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
