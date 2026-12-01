<?php

namespace App\Http\Resources;

use App\Models\UserSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin UserSetting
 */
class SettingsResource extends JsonResource
{
    public static $wrap = 'settings';

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'baseline_daily_cigarettes' => $this->baseline_daily_cigarettes,
            'pack_price' => round($this->pack_price, 2),
            'cigarettes_per_pack' => $this->cigarettes_per_pack,
            'price_per_cigarette' => round($this->pricePerCigarette(), 2),
            'daily_limit' => $this->daily_limit,
            'wake_time' => $this->wake_time,
            'theme' => $this->theme,
            'show_blood_pressure' => $this->show_blood_pressure,
            'reduction_started_at' => $this->reduction_started_at?->toIso8601String(),
            'reduction_started' => $this->reductionStarted(now()),
        ];
    }

    /**
     * Einstellungen werden bei Bedarf automatisch angelegt – die Antwort bleibt trotzdem 200.
     */
    public function withResponse(Request $request, JsonResponse $response): void
    {
        $response->setStatusCode(200);
    }
}
