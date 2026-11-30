<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckupRequest;
use App\Http\Requests\UpdateCheckupRequest;
use App\Http\Resources\CheckupResource;
use App\Models\Checkup;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CheckupController extends Controller
{
    public function store(StoreCheckupRequest $request): JsonResponse
    {
        $checkup = $request->user()->checkups()->create($request->validated());

        return (new CheckupResource($checkup))->response()->setStatusCode(201);
    }

    public function update(UpdateCheckupRequest $request, Checkup $checkup): CheckupResource
    {
        $data = $request->safe()->except('done');
        if ($request->has('done')) {
            $data['done_at'] = $request->boolean('done') ? now()->toDateString() : null;
        }
        $checkup->update($data);

        return new CheckupResource($checkup);
    }

    public function destroy(Checkup $checkup): JsonResponse
    {
        Gate::authorize('own', $checkup);
        $checkup->delete();

        return response()->json(['deleted' => true]);
    }
}
