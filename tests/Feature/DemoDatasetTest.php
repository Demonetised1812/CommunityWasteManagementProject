<?php

namespace Tests\Feature;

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
            $this->assertDatabaseHas('users', ['email' => $account['email'], 'role' => $account['role']->value]);
        }

        $this->assertSame(9, User::count());
        $this->assertGreaterThan(0, Report::count());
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
}
