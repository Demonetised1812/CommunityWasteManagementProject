<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Each column is guarded because some local databases were created from an
     * earlier version of the users migration.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'name')) {
                $table->string('name')->default('');
            }

            if (! Schema::hasColumn('users', 'block_number')) {
                $table->unsignedTinyInteger('block_number')->nullable();
            }

            if (! Schema::hasColumn('users', 'house_number')) {
                $table->string('house_number')->nullable();
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('resident');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('block_number');
        });
    }
};
