<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_the_landing_page_with_links_to_both_workflows(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee(route('register'))
            ->assertSee(route('login'))
            ->assertSee(route('impact'));
    }

    public function test_signed_in_users_are_sent_to_their_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }

    public function test_dashboard_renders_for_every_role(): void
    {
        foreach ([User::factory()->create(), User::factory()->cleaner()->create(), User::factory()->verifier()->create(), User::factory()->admin()->create()] as $user) {
            $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee(str($user->name)->before(' ')->toString());
        }
    }

    public function test_guests_are_redirected_to_login_from_the_app(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('report.create'))->assertRedirect(route('login'));
    }
}
