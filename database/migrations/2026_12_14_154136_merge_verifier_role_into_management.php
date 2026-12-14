<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The separate "recycling verifier" role was merged into Management, which
 * now confirms recycling weights itself.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'verifier')->update(['role' => 'admin']);
    }

    public function down(): void
    {
        // Nothing to restore: former verifiers can't be told apart from management.
    }
};
