<?php

use App\Support\DemoDataset;
use Illuminate\Database\Migrations\Migration;

/**
 * One-off: the live demo used to start with sample reports and drop-offs and
 * four demo accounts. It now starts empty with three accounts, so clear the
 * hosted demo database once. Only runs on a production demo deployment.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (app()->isProduction() && config('wastewise.demo_mode')) {
            app(DemoDataset::class)->reset();
        }
    }

    public function down(): void
    {
        // Nothing to undo.
    }
};
