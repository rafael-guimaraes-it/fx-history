<?php

namespace Database\Seeders;

use App\Models\Conversion;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Fictitious data for local demos only.
        Conversion::factory()->count(35)->create();
    }
}
