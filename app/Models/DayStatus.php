<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $date
 * @property bool $hard_day
 * @property bool $smoke_free_day
 */
class DayStatus extends Model
{
    protected $fillable = ['date', 'hard_day', 'smoke_free_day'];

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'hard_day' => 'boolean',
            'smoke_free_day' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
