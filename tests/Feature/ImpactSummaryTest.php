<?php

namespace Tests\Feature;

use App\Models\RecyclingRecord;
use App\Models\Report;
use App\Models\User;
use App\Services\ImpactSummary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ImpactSummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_totals_count_verified_weight_only_and_each_household_once(): void
    {
        $household = User::factory()->create(['block_number' => 3, 'house_number' => '12']);
        $sameHome = User::factory()->create(['block_number' => 3, 'house_number' => '12']);
        $otherHome = User::factory()->create(['block_number' => 5, 'house_number' => '7']);

        RecyclingRecord::factory()->for($household)->verified(2.0)->create();
        RecyclingRecord::factory()->for($household)->verified(3.0)->create();
        RecyclingRecord::factory()->for($sameHome)->verified(1.0)->create();
        RecyclingRecord::factory()->for($otherHome)->create(['weight_kg' => 9.0]);

        $impact = app(ImpactSummary::class)->build();

        $this->assertEquals(6.0, $impact['verified_kg']);
        $this->assertEquals(9.0, $impact['pending_kg']);
        $this->assertSame(1, $impact['participating_households']);
        $this->assertSame(2, $impact['registered_households']);
        $this->assertSame(3, $impact['verified_dropoffs']);
    }

    public function test_resolving_a_report_and_verifying_a_drop_off_updates_the_totals(): void
    {
        $resident = User::factory()->create();
        $cleaner = User::factory()->cleaner()->create();
        $management = User::factory()->admin()->create();
        $report = Report::factory()->for($resident)->create();
        $record = RecyclingRecord::factory()->for($resident)->create(['material_type' => 'paper', 'weight_kg' => 4.0]);

        $before = app(ImpactSummary::class)->build();
        $this->assertSame(0, $before['reports_resolved']);
        $this->assertSame(1, $before['reports_submitted']);
        $this->assertEquals(0.0, $before['verified_kg']);

        $this->actingAs($cleaner)->patch(route('report.status', $report), ['status' => 'resolved']);
        $this->actingAs($management)->patch(route('recycling.verify', $record), ['decision' => 'verify', 'verified_weight_kg' => 3.5]);

        $after = app(ImpactSummary::class)->build();
        $this->assertSame(1, $after['reports_resolved']);
        $this->assertSame(100, $after['resolution_rate']);
        $this->assertEquals(3.5, $after['verified_kg']);
        $this->assertSame(1, $after['participating_households']);
    }

    public function test_the_date_range_filters_activity(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 10:00'));
        RecyclingRecord::factory()->verified(2.0)->create();
        $this->travelTo(Carbon::parse('2026-12-10 10:00'));
        RecyclingRecord::factory()->verified(5.0)->create();

        $impact = app(ImpactSummary::class)->build(Carbon::parse('2026-12-05'), Carbon::parse('2026-12-14'));

        $this->assertEquals(5.0, $impact['verified_kg']);
        $this->assertSame('2026-12-05', $impact['from']->toDateString());
    }

    public function test_the_public_impact_board_is_anonymous_and_labelled(): void
    {
        $resident = User::factory()->create(['name' => 'Very Private Name', 'block_number' => 9, 'house_number' => '99']);
        RecyclingRecord::factory()->for($resident)->verified(2.5)->create();

        $this->get(route('impact'))
            ->assertOk()
            ->assertSee('2.5')
            ->assertSee('Demo / pilot data')
            ->assertDontSee('Very Private Name')
            ->assertDontSee('No. 99');
    }
}
