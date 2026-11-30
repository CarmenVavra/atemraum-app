<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateDayStatusRequest;
use App\Http\Resources\TodaySummaryResource;
use App\Services\TodayOverviewService;

class DayStatusController extends Controller
{
    public function __construct(private readonly TodayOverviewService $overview) {}

    public function update(UpdateDayStatusRequest $request): TodaySummaryResource
    {
        $status = $request->user()->dayStatusFor(now());
        $status->fill($request->validated())->save();

        return new TodaySummaryResource($this->overview->summary($request->user(), now()));
    }
}
