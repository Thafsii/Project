<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DegreeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $degrees = [
            // Bachelor's degrees (total 25 points)
            ['name' => 'bachelor', 'points' => 8],
            ['name' => 'bsc', 'points' => 8],
            ['name' => 'b.tech', 'points' => 9],
            ['name' => 'b.e', 'points' => 8],

            // Master's degrees (total 35 points)
            ['name' => 'master', 'points' => 10],
            ['name' => 'msc', 'points' => 10],
            ['name' => 'm.tech', 'points' => 12],
            ['name' => 'mba', 'points' => 8],

            // Doctorate (PhD) (total 40 points)
            ['name' => 'phd', 'points' => 40],
        ];

        DB::table('degrees')->insert($degrees);
    }
}
