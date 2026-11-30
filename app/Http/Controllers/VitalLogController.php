<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpsertVitalLogRequest;
use App\Http\Resources\VitalLogResource;

class VitalLogController extends Controller
{
    /**
     * Mini-Check-in / Vitalwerte für heute anlegen oder ergänzen.
     */
    public function upsert(UpsertVitalLogRequest $request): VitalLogResource
    {
        $log = $request->user()->vitalLogs()->firstOrNew(['date' => now()->toDateString()]);
        $log->fill($request->validated())->save();

        return new VitalLogResource($log);
    }
}
