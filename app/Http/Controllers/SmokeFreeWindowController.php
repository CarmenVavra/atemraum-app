<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSmokeFreeWindowRequest;
use App\Http\Requests\UpdateSmokeFreeWindowRequest;
use App\Http\Resources\SmokeFreeWindowResource;
use App\Models\SmokeFreeWindow;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class SmokeFreeWindowController extends Controller
{
    public function store(StoreSmokeFreeWindowRequest $request): JsonResponse
    {
        $data = $request->validated();
        if (! empty($data['after_wake_minutes'])) {
            $data['start_time'] = null;
            $data['end_time'] = null;
        }
        $data['weekdays'] = array_values(array_map('intval', $data['weekdays']));

        $window = $request->user()->smokeFreeWindows()->create($data);

        return (new SmokeFreeWindowResource($window))->response()->setStatusCode(201);
    }

    public function update(UpdateSmokeFreeWindowRequest $request, SmokeFreeWindow $smokeFreeWindow): SmokeFreeWindowResource
    {
        $smokeFreeWindow->update($request->validated());

        return new SmokeFreeWindowResource($smokeFreeWindow);
    }

    public function destroy(SmokeFreeWindow $smokeFreeWindow): JsonResponse
    {
        Gate::authorize('own', $smokeFreeWindow);
        $smokeFreeWindow->delete();

        return response()->json(['deleted' => true]);
    }
}
