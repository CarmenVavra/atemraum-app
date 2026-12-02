<?php

namespace Tests\Feature\Services;

use App\Enums\SmokeTrigger;
use App\Models\SmokeLog;
use App\Models\User;
use App\Services\PatternInsightService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatternInsightServiceTest extends TestCase
{
    use RefreshDatabase;

    private PatternInsightService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(CarbonImmutable::parse('2026-11-30 20:00:00')); // Montag
        $this->service = app(PatternInsightService::class);
    }

    public function test_heatmap_counts_cravings_per_weekday_and_slot(): void
    {
        $user = User::factory()->create(['created_at' => now()->subDays(30)]);
        SmokeLog::factory()->for($user)->at('2026-11-30 16:00:00')->create();           // Mo 15–18
        SmokeLog::factory()->for($user)->resisted()->at('2026-11-30 17:30:00')->create(); // Mo 15–18
        SmokeLog::factory()->for($user)->postponed()->at('2026-11-28 07:00:00')->create(); // Sa 6–9
        SmokeLog::factory()->for($user)->at('2026-11-20 16:00:00')->create();           // älter als 7 Tage

        $heatmap = $this->service->heatmap($user, now());

        $this->assertSame(2, $heatmap['cells'][3][0]);
        $this->assertSame(1, $heatmap['cells'][0][5]);
        $this->assertSame(2, $heatmap['max']);
        $this->assertSame('nachmittags (15–18 Uhr)', $heatmap['peak']['label']);
        $this->assertStringContainsString('nachmittags', $this->service->heatmapSummary($heatmap['peak']));
    }

    public function test_heatmap_summary_without_data_is_calm(): void
    {
        $heatmap = $this->service->heatmap(User::factory()->create(), now());

        $this->assertNull($heatmap['peak']);
        $this->assertStringContainsString('ohne Druck', $this->service->heatmapSummary(null));
    }

    public function test_levels_scale_relative_to_maximum(): void
    {
        $this->assertSame(0, $this->service->level(0, 5));
        $this->assertSame(1, $this->service->level(1, 5));
        $this->assertSame(4, $this->service->level(5, 5));
    }

    public function test_trigger_distribution_in_percent_with_top_trigger_tip(): void
    {
        $user = User::factory()->create(['created_at' => now()->subDays(30)]);
        $make = fn (SmokeTrigger $t, int $n) => SmokeLog::factory()->count($n)->for($user)->at('2026-11-29 10:00:00')->create(['trigger' => $t]);
        $make(SmokeTrigger::Stress, 3);
        $make(SmokeTrigger::CoffeeRoutine, 1);
        SmokeLog::factory()->for($user)->at('2026-11-29 10:00:00')->create(); // ohne Auslöser – zählt nicht

        $dist = $this->service->triggerDistribution($user, now());

        $this->assertSame(4, $dist['total']);
        $this->assertSame('stress', $dist['items'][0]['key']);
        $this->assertSame(75, $dist['items'][0]['percent']);
        $this->assertTrue($dist['items'][0]['top']);
        $this->assertSame('Stress', $dist['top']['label']);
        $this->assertStringContainsString('Atem-Reset', $dist['top']['tip']);
        $this->assertNotContains('other', array_column($dist['items'], 'key'));
    }
}
