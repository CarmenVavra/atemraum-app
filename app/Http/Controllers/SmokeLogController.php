<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSmokeLogRequest;
use App\Http\Requests\UpdateSmokeLogRequest;
use App\Http\Resources\SmokeLogResource;
use App\Http\Resources\TodaySummaryResource;
use App\Models\SmokeLog;
use App\Services\TodayOverviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SmokeLogController extends Controller
{
    public function __construct(private readonly TodayOverviewService $overview) {}

    public function store(StoreSmokeLogRequest $request): JsonResponse
    {
        $log = $request->user()->smokeLogs()->create([
            ...$request->validated(),
            'logged_at' => now(),
        ]);

        return response()->json([
            'log' => new SmokeLogResource($log),
            'summary' => new TodaySummaryResource($this->overview->summary($request->user(), now())),
        ], 201);
    }

    public function update(UpdateSmokeLogRequest $request, SmokeLog $smokeLog): JsonResponse
    {
        $smokeLog->update($request->validated());

        return response()->json(['log' => new SmokeLogResource($smokeLog)]);
    }

    public function destroy(Request $request, SmokeLog $smokeLog): JsonResponse
    {
        Gate::authorize('own', $smokeLog);
        $smokeLog->delete();

        return response()->json([
            'summary' => new TodaySummaryResource($this->overview->summary($request->user(), now())),
        ]);
    }
}
