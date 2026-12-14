<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('recycling_records', function (Blueprint $table) {
            $table->decimal('verified_weight_kg', 10, 2)->nullable()->after('weight_kg');
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            $table->string('verifier_note')->nullable()->after('verified_by');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recycling_records', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn(['verified_weight_kg', 'verifier_note']);
        });
    }
};
