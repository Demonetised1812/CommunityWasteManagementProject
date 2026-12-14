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

    public function test_the_reset_command_refuses_to_run_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('demo:reset')->assertFailed();
    }
}
