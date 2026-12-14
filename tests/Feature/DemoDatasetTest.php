<?php

namespace Tests\Feature;

use App\Models\GuideItem;
use App\Models\RecyclingRecord;
use App\Models\Report;
use App\Models\User;
use App\Support\DemoDataset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDatasetTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_reset_command_restores_the_labelled_demo_accounts(): void
    {
        User::factory()->count(3)->create();

        $this->artisan('demo:reset')->assertSuccessful();

        foreach (DemoDataset::accounts() as $account) {
            $this->assertDatabaseHas('users', ['email' => $account['email'], 'name' => $account['name'], 'role' => $account['role']->value]);
        }

        // A clean slate: only the demo accounts, and no reports or drop-offs.
        $this->assertSame(3, User::count());
        $this->assertSame(0, Report::count());
        $this->assertSame(0, RecyclingRecord::count());
        $this->assertGreaterThan(0, GuideItem::count());
    }

    public function test_the_if_empty_option_never_wipes_existing_data(): void
    {
        $user = User::factory()->create();

        $this->artisan('demo:reset', ['--if-empty' => true])->assertSuccessful();

        $this->assertSame(1, User::count());
        $this->assertTrue($user->exists);
    }

    public function test_the_if_empty_option_seeds_a_new_database(): void
    {
        $this->artisan('demo:reset', ['--if-empty' => true])->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'resident@demo.test']);
    }

    public function test_preparing_the_database_seeds_it_once_in_demo_mode(): void
    {
        config(['wastewise.demo_mode' => true]);

        $this->artisan('app:prepare-database')->assertSuccessful();
        $count = User::count();
        $this->artisan('app:prepare-database')->assertSuccessful();

        $this->assertGreaterThan(0, $count);
        $this->assertSame($count, User::count());
    }

    public function test_the_reset_command_refuses_to_run_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('demo:reset')->assertFailed();
    }

    public function test_management_can_reset_the_demo_from_the_app(): void
    {
        config(['wastewise.demo_mode' => true]);
        app(DemoDataset::class)->seed();
        $management = User::firstWhere('email', 'management@demo.test');
        Report::factory()->create(['description' => 'Added during the demo']);
        User::factory()->create(['email' => 'judge@example.com']);

        $this->actingAs($management)->post(route('admin.demo.reset'))->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertSame(0, Report::count());
        $this->assertDatabaseMissing('users', ['email' => 'judge@example.com']);
        $this->assertDatabaseHas('users', ['email' => 'resident@demo.test']);
    }

    public function test_only_management_can_reset_and_only_in_demo_mode(): void
    {
        config(['wastewise.demo_mode' => true]);
        $this->actingAs(User::factory()->create())->post(route('admin.demo.reset'))->assertForbidden();
        $this->actingAs(User::factory()->cleaner()->create())->post(route('admin.demo.reset'))->assertForbidden();

        config(['wastewise.demo_mode' => false]);
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.demo.reset'))->assertNotFound();
    }
}
