<?php

namespace App\Http\Resources;

use App\Models\VitalLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin VitalLog
 */
class VitalLogResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'date' => $this->date->toDateString(),
            'sleep_quality' => $this->sleep_quality,
            'energy_level' => $this->energy_level,
            'breathing_comfort' => $this->breathing_comfort,
            'systolic_bp' => $this->systolic_bp,
            'diastolic_bp' => $this->diastolic_bp,
            'resting_heart_rate' => $this->resting_heart_rate,
            'note' => $this->note,
        ];
    }

    /**
     * Upsert per PUT ist idempotent – immer 200, auch wenn der Tageseintrag gerade erst entstanden ist.
     */
    public function withResponse(Request $request, JsonResponse $response): void
    {
        $response->setStatusCode(200);
    }
}
