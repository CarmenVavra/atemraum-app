<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property Carbon|null $due_date
 * @property Carbon|null $done_at
 * @property bool $reminder_set
 * @property string|null $notes
 */
class Checkup extends Model
{
    protected $fillable = ['title', 'description', 'due_date', 'done_at', 'reminder_set', 'notes'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date:Y-m-d',
            'done_at' => 'date:Y-m-d',
            'reminder_set' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Status für die UI: done | due | reminder | open
     */
    public function status(): string
    {
        return match (true) {
            $this->done_at !== null => 'done',
            $this->due_date !== null => 'due',
            $this->reminder_set => 'reminder',
            default => 'open',
        };
    }
}
