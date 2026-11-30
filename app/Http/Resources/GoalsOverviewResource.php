<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Wunsch-Töpfe inkl. berechnetem Fortschritt (aus ReductionMetricsService::goalProgress).
 *
 * @property list<array<string, mixed>> $resource
 */
class GoalsOverviewResource extends JsonResource
{
    public static $wrap = 'goals';

    /**
     * @return array<int, array<string, mixed>>
     */
    public function toArray(Request $request): array
    {
        return $this->resource;
    }
}
