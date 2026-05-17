<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        // Wipe existing records so re-seeding stays clean
        Job::truncate();

        // Seed 25 realistic job listings across all seniority tiers
        Job::factory(25)->create();
    }
}