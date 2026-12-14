<?php

namespace Tests\Feature;

use App\Models\GuideItem;
use App\Models\User;
use App\Services\GuideMatch;
use App\Services\RecyclingGuideMatcher;
use Database\Seeders\GuideItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecyclingGuideTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(GuideItemSeeder::class);
        config(['wastewise.ai.api_key' => null]);
    }

    public function test_a_clear_description_matches_one_item(): void
    {
        $match = app(RecyclingGuideMatcher::class)->match('empty drink can');

        $this->assertSame(GuideMatch::Matched, $match->outcome);
        $this->assertSame('Drink can', $match->item->name);
    }

    public function test_an_ambiguous_description_offers_candidates(): void
    {
        $match = app(RecyclingGuideMatcher::class)->match('bottle');

        $this->assertSame(GuideMatch::Ambiguous, $match->outcome);
        $this->assertGreaterThan(1, $match->candidates->count());
    }

    public function test_an_item_missing_from_the_list_asks_the_resident_to_check(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('recycling.guide', ['q' => 'car tyre']))
            ->assertOk()
            ->assertSee('No clear match')
            ->assertSee('check with the recycling contact');
    }

    public function test_the_ai_match_uses_saved_instructions_and_sends_only_the_description(): void
    {
        config(['wastewise.ai.api_key' => 'test-key']);
        $can = GuideItem::firstWhere('name', 'Drink can');
        $resident = User::factory()->create(['email' => 'private@example.com', 'house_number' => '42']);

        Http::fake([
            '*' => Http::response(['choices' => [['message' => ['content' => json_encode(['match_id' => $can->id, 'candidate_ids' => [], 'confidence' => 'high'])]]]]),
        ]);

        $this->actingAs($resident)
            ->get(route('recycling.guide', ['q' => 'crushed soda thing']))
            ->assertOk()
            ->assertSee('Drink can')
            ->assertSee($can->preparation)
            ->assertSee('Matched with AI');

        Http::assertSent(function (Request $request): bool {
            $body = $request->body();

            return str_contains($body, 'crushed soda thing')
                && ! str_contains($body, 'private@example.com')
                && ! str_contains($body, '"42"');
        });
    }

    public function test_the_guide_falls_back_when_the_ai_service_is_unavailable(): void
    {
        config(['wastewise.ai.api_key' => 'test-key']);
        Http::fake(['*' => Http::response('Service unavailable', 503)]);

        $this->actingAs(User::factory()->create())
            ->get(route('recycling.guide', ['q' => 'empty drink can']))
            ->assertOk()
            ->assertSee('AI service is unavailable')
            ->assertSee('Drink can')
            ->assertSee('Browse the full list');
    }

    public function test_management_can_edit_the_list_and_others_cannot(): void
    {
        $payload = ['name' => 'Egg carton', 'material' => 'paper', 'accepted' => '1', 'bin' => 'Blue bin · Paper', 'preparation' => 'Keep dry.', 'keywords' => 'egg tray'];

        $this->actingAs(User::factory()->create())->post(route('admin.guide-items.store'), $payload)->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.guide-items.store'), $payload)
            ->assertRedirect(route('admin.guide-items.index'));

        $this->assertDatabaseHas('guide_items', ['name' => 'Egg carton', 'accepted' => true]);
        $this->assertSame('Egg carton', app(RecyclingGuideMatcher::class)->match('egg carton')->item?->name);
    }
}
