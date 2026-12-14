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
        Schema::create('guide_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('material');
            $table->boolean('accepted')->default(true);
            $table->string('bin');
            $table->text('preparation');
            $table->string('keywords')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guide_items');
    }
};
