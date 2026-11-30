<?php

namespace App\Http\Resources;

use App\Models\BreathingSession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BreathingSession
 */
class BreathingSessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'planned_seconds' => $this->planned_seconds,
            'duration_seconds' => $this->duration_seconds,
            'completed' => $this->completed,
            'feeling' => $this->feeling,
            'started_at' => $this->started_at->toIso8601String(),
        ];
    }
}
