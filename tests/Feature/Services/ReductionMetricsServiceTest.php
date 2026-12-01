<?php

namespace Tests\Feature\Services;

use App\Models\SmokeLog;
use App\Models\User;
use App\Services\ReductionMetricsService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReductionMetricsServiceTest extends TestCase
{
    use RefreshDatabase;

    private ReductionMetricsService $service;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(CarbonImmutable::parse('2026-11-30 14:00:00'));
        $this->service = app(ReductionMetricsService::class);
        $this->user = User::factory()->create();
        $this->user->setting()->update([
            'baseline_daily_cigarettes' => 15,
            'pack_price' => 8.20,
            'cigarettes_per_pack' => 20,
            'daily_limit' => 8,
            'reduction_started_at' => '2026-11-01 00:00:00',
        ]);
        $this->user = $this->user->fresh();
    }

    private function smoke(int $count, string $date = '2026-11-30'): void
    {
        for ($i = 0; $i < $count; $i++) {
            SmokeLog::factory()->for($this->user)->at(sprintf('%s 08:%02d:00', $date, $i))->create();
        }
    }

    public function test_corridor_below_at_and_above_limit_uses_calm_messages(): void
    {
        $this->smoke(4);
        $c = $this->service->corridor($this->user, now());
        $this->assertSame(4, $c['count']);
        $this->assertSame(8, $c['scale']);
        $this->assertSame('Noch 4 im Korridor – du bestimmst das Tempo.', $c['message']);
        $this->assertSame('Sanfte Reduktion', $c['badge']);

        $this->smoke(4, '2026-11-30');
        $this->assertSame('Korridor erreicht. Ein kurzer Aufschub kann jetzt gut tun.', $this->service->corridor($this->user, now())['message']);

        SmokeLog::factory()->for($this->user)->at('2026-11-30 12:00:00')->create();
        $over = $this->service->corridor($this->user, now());
        $this->assertSame('Heute etwas mehr – das ist okay. Morgen ist ein neuer Tag.', $over['message']);
        $this->assertSame(9, $over['scale']);
    }

    public function test_hard_day_adds_buffer_of_two(): void
    {
        $this->user->dayStatuses()->create(['date' => '2026-11-30', 'hard_day' => true]);
        $this->smoke(3);

        $c = $this->service->corridor($this->user, now());

        $this->assertSame(2, $c['buffer']);
        $this->assertSame(10, $c['scale']);
        $this->assertSame('Schwerer Tag · Puffer', $c['badge']);
        $this->assertStringContainsString('bis zu 10', $c['message']);
    }

    public function test_smoke_free_day_reports_day_progress(): void
    {
        $this->user->dayStatuses()->create(['date' => '2026-11-30', 'smoke_free_day' => true]);

        $c = $this->service->corridor($this->user, now());

        $this->assertSame('smoke_free', $c['mode']);
        $this->assertSame('Rauchfreier Tag', $c['badge']);
        $this->assertSame('Schon 50 % des Tages geschafft – Schritt für Schritt.', $c['message']); // (14 − 6) / 16
    }

    public function test_counts_avoided_cravings_and_completed_resets(): void
    {
        SmokeLog::factory()->for($this->user)->postponed(5)->at('2026-11-30 10:00:00')->create();
        SmokeLog::factory()->for($this->user)->resisted()->at('2026-11-30 11:00:00')->create();
        $this->user->breathingSessions()->create(['planned_seconds' => 60, 'duration_seconds' => 60, 'completed' => true, 'started_at' => now()]);
        $this->user->breathingSessions()->create(['planned_seconds' => 60, 'duration_seconds' => 20, 'completed' => false, 'started_at' => now()]);

        $counts = $this->service->countsForDay($this->user, now());

        $this->assertSame(['smoked' => 0, 'avoided' => 2, 'resets' => 1], $counts);
    }

    public function test_totals_count_only_active_days(): void
    {
        $this->smoke(5, '2026-11-28');   // 10 gespart
        $this->smoke(15, '2026-11-29');  // 0 gespart (Wert = Ausgangswert)
        $this->smoke(4, '2026-11-30');   // 11 gespart (heute)
        // 2026-11-27: keine Nutzung → zählt nicht

        $totals = $this->service->totals($this->user, now());

        $this->assertSame(3, $totals['active_days']);
        $this->assertSame(21, $totals['cigarettes_avoided']);
        $this->assertSame(round(21 * 0.41, 2), $totals['money_saved']);
        $this->assertSame(105, $totals['minutes_gained']);
        $this->assertSame(4.51, $totals['saved_today']);
    }

    public function test_reward_goals_are_filled_by_priority(): void
    {
        $this->smoke(5, '2026-11-29'); // 10 × 0,41 = 4,10 €
        $this->smoke(15, '2026-11-30'); // 0 €
        $this->user->rewardGoals()->createMany([
            ['title' => 'Erst', 'target_amount' => 3, 'position' => 0],
            ['title' => 'Zweit', 'target_amount' => 10, 'initial_amount' => 2, 'position' => 1],
        ]);

        $goals = $this->service->goalProgress($this->user, now());

        $this->assertSame([3.0, 3.1], array_column($goals, 'saved'));
        $this->assertSame([100, 31], array_column($goals, 'percent'));
        $this->assertTrue($goals[0]['active']);
        $this->assertFalse($goals[1]['active']);
    }

    public function test_limit_suggestion_only_after_good_week_and_respects_snooze(): void
    {
        foreach (['2026-11-25', '2026-11-26', '2026-11-27'] as $date) {
            $this->smoke(6, $date);
        }

        $this->assertSame(7, $this->service->limitSuggestion($this->user, now()));

        $this->user->setting()->update(['limit_suggestion_snoozed_until' => '2026-12-05']);
        $this->assertNull($this->service->limitSuggestion($this->user->fresh(), now()));
    }

    public function test_no_limit_suggestion_when_above_limit(): void
    {
        foreach (['2026-11-25', '2026-11-26', '2026-11-27'] as $date) {
            $this->smoke(9, $date);
        }

        $this->assertNull($this->service->limitSuggestion($this->user, now()));
    }
}
