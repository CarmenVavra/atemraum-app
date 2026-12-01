<?php

use App\Http\Controllers\BreathingSessionController;
use App\Http\Controllers\CheckupController;
use App\Http\Controllers\DayStatusController;
use App\Http\Controllers\DoctorQuestionController;
use App\Http\Controllers\GoalsController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RadarController;
use App\Http\Controllers\ReductionStartController;
use App\Http\Controllers\RewardGoalController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SmokeFreeWindowController;
use App\Http\Controllers\SmokeLogController;
use App\Http\Controllers\TodayController;
use App\Http\Controllers\VitalController;
use App\Http\Controllers\VitalLogController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/heute');

// Rechtliches – öffentlich erreichbar
Route::get('/impressum', [LegalController::class, 'imprint'])->name('legal.imprint');
Route::get('/datenschutz', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::view('/offline', 'offline')->name('offline');

Route::middleware('auth')->group(function () {
    // Bereiche
    Route::get('/heute', [TodayController::class, 'index'])->name('today');
    Route::get('/radar', [RadarController::class, 'index'])->name('radar');
    Route::get('/vital', [VitalController::class, 'index'])->name('vital');
    Route::get('/ziele', [GoalsController::class, 'index'])->name('goals');

    // JSON-Aktionen (Alpine.js)
    Route::get('/heute/summary', [TodayController::class, 'summary'])->name('today.summary');
    Route::put('/day-status', [DayStatusController::class, 'update'])->name('day-status.update');

    Route::post('/smoke-logs', [SmokeLogController::class, 'store'])->name('smoke-logs.store');
    Route::patch('/smoke-logs/{smokeLog}', [SmokeLogController::class, 'update'])->name('smoke-logs.update');
    Route::delete('/smoke-logs/{smokeLog}', [SmokeLogController::class, 'destroy'])->name('smoke-logs.destroy');

    Route::post('/breathing-sessions', [BreathingSessionController::class, 'store'])->name('breathing-sessions.store');
    Route::patch('/breathing-sessions/{breathingSession}', [BreathingSessionController::class, 'update'])->name('breathing-sessions.update');

    Route::put('/vitals/today', [VitalLogController::class, 'upsert'])->name('vitals.upsert');

    Route::apiResource('checkups', CheckupController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('doctor-questions', DoctorQuestionController::class)->only(['store', 'update', 'destroy'])
        ->parameters(['doctor-questions' => 'doctorQuestion']);
    Route::apiResource('smoke-free-windows', SmokeFreeWindowController::class)->only(['store', 'update', 'destroy'])
        ->parameters(['smoke-free-windows' => 'smokeFreeWindow']);
    Route::apiResource('reward-goals', RewardGoalController::class)->only(['store', 'update', 'destroy'])
        ->parameters(['reward-goals' => 'rewardGoal']);
    Route::post('/reward-goals/{rewardGoal}/move', [RewardGoalController::class, 'move'])->name('reward-goals.move');

    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/limit-suggestion', [SettingsController::class, 'limitSuggestion'])->name('settings.limit-suggestion');
    Route::put('/settings/reduction-start', [ReductionStartController::class, 'update'])->name('reduction-start.update');
    Route::delete('/settings/reduction-start', [ReductionStartController::class, 'destroy'])->name('reduction-start.destroy');

    // Konto (Breeze)
    Route::get('/konto', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/konto', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/konto', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
