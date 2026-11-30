<?php

namespace App\Http\Controllers;

use App\Http\Resources\CheckupResource;
use App\Http\Resources\DoctorQuestionResource;
use App\Services\SmokeFreeWindowService;
use App\Services\VitalInsightService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VitalController extends Controller
{
    /** Regenerations-Meilensteine in Minuten (allgemeine Orientierung, kein medizinischer Rat). */
    public const RECOVERY_MILESTONES = [
        ['minutes' => 20, 'label' => 'nach 20 Min.', 'text' => 'Puls und Blutdruck beruhigen sich'],
        ['minutes' => 720, 'label' => 'nach 12 Std.', 'text' => 'Kohlenmonoxid im Blut normalisiert sich'],
        ['minutes' => 1440, 'label' => 'nach 24 Std.', 'text' => 'Herz und Kreislauf werden entlastet'],
    ];

    public function __construct(
        private readonly VitalInsightService $vitals,
        private readonly SmokeFreeWindowService $windows,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $now = now();

        $series = [14 => $this->vitals->series($user, $now, 14), 30 => $this->vitals->series($user, $now, 30)];
        $trendSentence = $this->vitals->trendSentence($series[14]);
        $bloodPressure = $this->vitals->bloodPressure($user);
        $islandMinutes = $this->windows->currentSmokeFreeMinutes($user, $now);
        $milestones = self::RECOVERY_MILESTONES;
        $settings = $user->setting();
        $today = $user->vitalLogs()->whereDate('date', $now->toDateString())->first();
        $checkups = CheckupResource::collection($user->checkups()->orderBy('id')->get())->resolve();
        $questions = DoctorQuestionResource::collection($user->doctorQuestions()->orderBy('id')->get())->resolve();

        return view('pages.vital', compact('series', 'trendSentence', 'bloodPressure', 'islandMinutes', 'milestones', 'settings', 'today', 'checkups', 'questions'));
    }
}
