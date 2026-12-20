<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // No default test user or hardcoded login credentials.
        $this->call(UniversitySeeder::class);
    }
}
