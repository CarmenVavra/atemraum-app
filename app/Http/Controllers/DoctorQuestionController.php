<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorQuestionRequest;
use App\Http\Requests\UpdateDoctorQuestionRequest;
use App\Http\Resources\DoctorQuestionResource;
use App\Models\DoctorQuestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class DoctorQuestionController extends Controller
{
    public function store(StoreDoctorQuestionRequest $request): JsonResponse
    {
        $question = $request->user()->doctorQuestions()->create($request->validated());

        return (new DoctorQuestionResource($question))->response()->setStatusCode(201);
    }

    public function update(UpdateDoctorQuestionRequest $request, DoctorQuestion $doctorQuestion): DoctorQuestionResource
    {
        $doctorQuestion->update($request->validated());

        return new DoctorQuestionResource($doctorQuestion);
    }

    public function destroy(DoctorQuestion $doctorQuestion): JsonResponse
    {
        Gate::authorize('own', $doctorQuestion);
        $doctorQuestion->delete();

        return response()->json(['deleted' => true]);
    }
}
