<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $skills = ['Java', 'Python', 'React', 'Excel', 'JavaScript', 'PHP', 'Laravel'];
    
    foreach ($skills as $skill) {
        \App\Models\Skill::create(['name' => $skill]);
    }
}
}
