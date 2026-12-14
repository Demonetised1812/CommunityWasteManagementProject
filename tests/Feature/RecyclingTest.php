<?php

namespace Tests\Feature;

use App\Enums\RecyclingStatus;
use App\Models\RecyclingRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecyclingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_resident_can_log_a_drop_off_in_kg(): void
    {
        $resident = User::factory()->create();

        $this->actingAs($resident)
            ->post(route('recycling.store'), ['material_type' => 'metal', 'weight_kg' => 2.4])
            ->assertRedirect(route('recycling.index'));

        $record = RecyclingRecord::sole();
        $this->assertTrue($record->user->is($resident));
        $this->assertSame(RecyclingStatus::Pending, $record->status);
        $this->assertEquals(2.4, $record->weight_kg);
        $this->assertEquals(0, $record->money_earned);
    }

    public function test_management_confirms_a_weight_and_the_reward_is_calculated_from_the_verified_weight(): void
    {
        config(['wastewise.materials.metal.rate' => 1.50]);
        $management = User::factory()->admin()->create();
        $record = RecyclingRecord::factory()->create(['material_type' => 'metal', 'weight_kg' => 2.40]);

        $this->actingAs($management)
            ->patch(route('recycling.verify', $record), ['decision' => 'verify', 'verified_weight_kg' => 2.00])
            ->assertSessionHasNoErrors();

        $record->refresh();
        $this->assertSame(RecyclingStatus::Verified, $record->status);
        $this->assertEquals(2.00, $record->verified_weight_kg);
        $this->assertEquals(3.00, $record->money_earned);
        $this->assertTrue($record->verifier->is($management));
        $this->assertNotNull($record->verified_at);
    }

    public function test_the_reward_shows_on_the_residents_recycling_page(): void
    {
        config(['wastewise.materials.paper.rate' => 0.20]);
        $resident = User::factory()->create();
        RecyclingRecord::factory()->for($resident)->verified(5.0)->create(['material_type' => 'paper']);

        $this->actingAs($resident)
            ->get(route('recycling.index'))
            ->assertOk()
            ->assertSee('RM 1.00')
            ->assertSee('5.0');
    }

    public function test_a_rejection_needs_a_note_and_earns_nothing(): void
    {
        $management = User::factory()->admin()->create();
        $record = RecyclingRecord::factory()->create();

        $this->actingAs($management)
            ->patch(route('recycling.verify', $record), ['decision' => 'reject'])
            ->assertSessionHasErrors('verifier_note');

        $this->actingAs($management)
            ->patch(route('recycling.verify', $record), ['decision' => 'reject', 'verifier_note' => 'Mixed with food waste.'])
            ->assertSessionHasNoErrors();

        $this->assertSame(RecyclingStatus::Rejected, $record->fresh()->status);
        $this->assertEquals(0, $record->fresh()->money_earned);
    }

    public function test_residents_and_cleaners_cannot_verify(): void
    {
        $record = RecyclingRecord::factory()->create();

        foreach ([User::factory()->create(), User::factory()->cleaner()->create()] as $user) {
            $this->actingAs($user)
                ->patch(route('recycling.verify', $record), ['decision' => 'verify', 'verified_weight_kg' => 1])
                ->assertForbidden();
        }

        $this->assertSame(RecyclingStatus::Pending, $record->fresh()->status);
    }

    public function test_a_record_cannot_be_verified_twice(): void
    {
        $management = User::factory()->admin()->create();
        $record = RecyclingRecord::factory()->verified()->create();

        $this->actingAs($management)
            ->patch(route('recycling.verify', $record), ['decision' => 'verify', 'verified_weight_kg' => 50])
            ->assertForbidden();
    }

    public function test_residents_only_see_their_own_drop_offs(): void
    {
        $resident = User::factory()->create();
        $neighbour = User::factory()->create(['block_number' => 7, 'house_number' => '7B']);
        RecyclingRecord::factory()->for($neighbour)->create();

        $this->actingAs($resident)->get(route('recycling.index'))->assertOk()->assertDontSee($neighbour->household_label);
        $this->actingAs(User::factory()->admin()->create())->get(route('recycling.index'))->assertOk()->assertSee($neighbour->household_label);
    }
}
