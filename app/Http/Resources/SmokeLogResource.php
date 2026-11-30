<?php

namespace App\Http\Resources;

use App\Models\SmokeLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SmokeLog
 */
class SmokeLogResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'trigger' => $this->trigger?->value,
            'intensity' => $this->intensity,
            'delay_minutes' => $this->delay_minutes,
            'logged_at' => $this->logged_at->toIso8601String(),
        ];
    }
}
