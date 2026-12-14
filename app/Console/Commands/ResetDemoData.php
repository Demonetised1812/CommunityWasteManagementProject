<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\DemoDataset;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('demo:reset {--force : Run even when the app is in production} {--if-empty : Only seed when there are no accounts yet}')]
#[Description('Restore the labelled demo accounts and starting dataset')]
class ResetDemoData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(DemoDataset $dataset): int
    {
        // Used when the server starts: seed a brand-new database, never wipe a used one.
        if ($this->option('if-empty') && User::query()->exists()) {
            $this->components->info('Accounts already exist, leaving the data as it is.');

            return self::SUCCESS;
        }

        if (app()->isProduction() && ! $this->option('force')) {
            $this->components->error('Refusing to wipe data in production. Pass --force if this really is a demo environment.');

            return self::FAILURE;
        }

        $dataset->reset();

        $this->components->info('Demo dataset restored.');
        $this->table(
            ['Account', 'Role', 'Password'],
            collect(DemoDataset::accounts())->map(fn (array $account): array => [
                $account['email'],
                $account['role']->label(),
                config('wastewise.demo_password'),
            ]),
        );

        return self::SUCCESS;
    }
}
