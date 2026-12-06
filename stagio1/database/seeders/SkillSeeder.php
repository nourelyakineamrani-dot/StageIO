<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            // Languages & Core Web
            'TypeScript', 'HTML', 'CSS', 'PHP',  'C#', 'Ruby', 
            'Go', 'Kotlin', 'Rust', 'C', 'C++', 'Dart', 'Swift', 'Objective-C', 
            'Bash', 'PowerShell', 'Scala', 'Perl',  'MATLAB', 'Assembly',

            // Frontend Frameworks
            'Vue.js', 'Angular', 'Next.js', 'Nuxt.js', 'Svelte', 'Tailwind CSS', 'Bootstrap',

            // Backend Frameworks & Runtimes
            'Node.js', 'Express.js', 'Spring Boot', 'ASP.NET', 'Django', 'FastAPI', 'Flask', 'Symfony',

            // Mobile & Desktop
            'Flutter', 

            // Databases & Caching
            'MySQL', 'PostgreSQL', 'MongoDB', 'SQLite', 'Firebase', 'Redis', 'Oracle SQL', 'MariaDB',

            // APIs & Architectures
            'REST API', 'GraphQL', 'OOP',

            // AI, Data Science & Analytics
            'Artificial Intelligence', 'Machine Learning', 'TensorFlow', 'Pandas', 


            // Cloud & DevOps
            'Jenkins', 'Kubernetes', 'Azure', 'AWS', 'Google Cloud', 

            // UI/UX & Security
            'UI/UX Design', 'Cybersecurity'
        ];

        foreach ($skills as $skillName) {
            // firstOrCreate تضمن عدم تكرار المهارة إذا كانت موجودة مسبقاً في الداتا بايز
            Skill::firstOrCreate(['name' => $skillName]);
        }
    }
}
