<?php

namespace App\Http\Controllers;

use App\Actions\ScheduleReductionStart;
use App\Http\Requests\StartReductionRequest;
use App\Http\Resources\SettingsResource;
use Illuminate\Http\Request;

class ReductionStartController extends Controller
{
    public function __construct(private readonly ScheduleReductionStart $schedule) {}

    public function update(StartReductionRequest $request): SettingsResource
    {
        return new SettingsResource($this->schedule->handle($request->user(), $request->validated('date'), now()));
    }

    public function destroy(Request $request): SettingsResource
    {
        return new SettingsResource($this->schedule->reset($request->user()));
    }
}
