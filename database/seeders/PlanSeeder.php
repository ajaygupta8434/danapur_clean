<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        DB::table('plans')->insert([
            [
                'name' => '3 Months',
                'price' => 999,
                'duration_months' => 3,
                'popular' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
              [
                'name' => '6 Months',
                'price' => 1799,
                'duration_months' => 6,
                'popular' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => '1 Year',
                'price' => 2999,
                'duration_months' => 12,
                'popular' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
    }

