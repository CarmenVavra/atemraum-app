<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property float $target_amount
 * @property float $initial_amount
 * @property int $position
 */
class RewardGoal extends Model
{
    protected $fillable = ['title', 'target_amount', 'initial_amount', 'position'];

    protected function casts(): array
    {
        return [
            'target_amount' => 'float',
            'initial_amount' => 'float',
            'position' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
