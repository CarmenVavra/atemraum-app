<?php

namespace App\Http\Resources;

use App\Models\Checkup;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Checkup
 */
class CheckupResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'due_date' => $this->due_date?->toDateString(),
            'due_label' => $this->due_date?->locale('de')->translatedFormat('j. M'),
            'done_at' => $this->done_at?->toDateString(),
            'done_label' => $this->done_at?->locale('de')->translatedFormat('j. M'),
            'reminder_set' => $this->reminder_set,
            'notes' => $this->notes,
            'status' => $this->status(),
        ];
    }
}
