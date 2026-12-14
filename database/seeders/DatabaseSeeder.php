<?php

namespace Database\Seeders;

use App\Support\DemoDataset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with the labelled demo dataset.
     */
    public function run(): void
    {
        app(DemoDataset::class)->seed();
    }
}
