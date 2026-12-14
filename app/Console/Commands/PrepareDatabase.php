<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:prepare-database')]
#[Description('Apply missing migrations and, in demo mode, seed an empty database')]
class PrepareDatabase extends Command
{
    /**
     * Any fixed number works; it just has to be the same for every instance.
     */
    private const LOCK_ID = 7_243_911;

    /**
     * Runs when a server container starts (see docker/start.sh).
     *
     * Several containers can start at the same moment, so on Postgres they
     * take turns using an advisory lock. Each step is safe to repeat.
     */
    public function handle(): int
    {
        $usesPostgres = DB::connection()->getDriverName() === 'pgsql';

        if ($usesPostgres) {
            DB::select('select pg_advisory_lock(?)', [self::LOCK_ID]);
        }

        try {
            $this->call('migrate', ['--force' => true]);

            if (config('wastewise.demo_mode')) {
                $this->call('demo:reset', ['--force' => true, '--if-empty' => true]);
            }
        } finally {
            if ($usesPostgres) {
                DB::select('select pg_advisory_unlock(?)', [self::LOCK_ID]);
            }
        }

        return self::SUCCESS;
    }
}
