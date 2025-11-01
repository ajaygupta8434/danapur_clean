<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Yaha apne sab seeders ko call karna hai
        $this->call([
            PlanSeeder::class,
        ]);
    }
}
