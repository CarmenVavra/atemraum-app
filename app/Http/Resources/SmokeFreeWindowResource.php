<?php

namespace App\Http\Resources;

use App\Models\SmokeFreeWindow;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SmokeFreeWindow
 */
class SmokeFreeWindowResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'description' => $this->description(),
            'after_wake_minutes' => $this->after_wake_minutes,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'weekdays' => array_map('intval', $this->weekdays ?? []),
            'is_active' => $this->is_active,
        ];
    }
}
