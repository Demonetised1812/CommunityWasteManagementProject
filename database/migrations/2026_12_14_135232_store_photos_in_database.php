<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Photos are kept in the database instead of on disk.
 *
 * Serverless hosts such as Vercel have no shared, persistent filesystem, so a
 * photo saved to disk by one request may be missing for the next. Photos are
 * resized in the browser before upload, so each one is only a few hundred KB.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (['report_photos', 'recycling_photos'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('photo_path');
            });

            Schema::table($table, function (Blueprint $table) {
                $table->string('mime_type')->default('image/jpeg');
                $table->longText('data')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['report_photos', 'recycling_photos'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn(['mime_type', 'data']);
                $table->string('photo_path')->default('');
            });
        }
    }
};
