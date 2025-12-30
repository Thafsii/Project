<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'Python', 'points' => 3],
            ['name' => 'Java', 'points' => 3],
            ['name' => 'C++', 'points' => 2],
            ['name' => 'JavaScript', 'points' => 2],
            ['name' => 'SQL', 'points' => 2],
            ['name' => 'HTML/CSS', 'points' => 1],
            ['name' => 'Ruby', 'points' => 2],
            ['name' => 'PHP', 'points' => 2],
            ['name' => 'Swift', 'points' => 3],
            ['name' => 'Kotlin', 'points' => 3],
            ['name' => 'Git', 'points' => 3],
            ['name' => 'GitHub', 'points' => 2],
            ['name' => 'Machine Learning', 'points' => 2],
            ['name' => 'Data Analysis', 'points' => 2],
            ['name' => 'Problem Solving', 'points' => 1],
            ['name' => 'Communication', 'points' => 1],
            ['name' => 'Teamwork', 'points' => 1],
            ['name' => 'Leadership', 'points' => 2],
            ['name' => 'Time Management', 'points' => 1],
            ['name' => 'Adaptability', 'points' => 1],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']], // unique key
                ['points' => $skill['points']]
            );
        }
    }
}
