<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $question
 * @property bool $done
 */
class DoctorQuestion extends Model
{
    protected $fillable = ['question', 'done'];

    protected function casts(): array
    {
        return ['done' => 'boolean'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
