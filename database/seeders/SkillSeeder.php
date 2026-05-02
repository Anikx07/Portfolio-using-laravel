<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Frontend
            ['name' => 'HTML5 / CSS3',      'category' => 'Frontend',                 'proficiency' => 95, 'sort_order' => 1],
            ['name' => 'Tailwind CSS',       'category' => 'Frontend',                 'proficiency' => 90, 'sort_order' => 2],
            ['name' => 'JavaScript',         'category' => 'Frontend',                 'proficiency' => 85, 'sort_order' => 3],
            ['name' => 'Alpine.js',          'category' => 'Frontend',                 'proficiency' => 80, 'sort_order' => 4],
            ['name' => 'Vue.js',             'category' => 'Frontend',                 'proficiency' => 70, 'sort_order' => 5],

            // Backend
            ['name' => 'PHP 8.x',           'category' => 'Backend',                  'proficiency' => 92, 'sort_order' => 1],
            ['name' => 'Laravel',            'category' => 'Backend',                  'proficiency' => 93, 'sort_order' => 2],
            ['name' => 'Filament',           'category' => 'Backend',                  'proficiency' => 88, 'sort_order' => 3],
            ['name' => 'Livewire',           'category' => 'Backend',                  'proficiency' => 82, 'sort_order' => 4],
            ['name' => 'RESTful APIs',       'category' => 'Backend',                  'proficiency' => 85, 'sort_order' => 5],

            // Database
            ['name' => 'MySQL',             'category' => 'Database',                  'proficiency' => 90, 'sort_order' => 1],
            ['name' => 'SQLite',            'category' => 'Database',                  'proficiency' => 75, 'sort_order' => 2],
            ['name' => 'Database Design',   'category' => 'Database',                  'proficiency' => 88, 'sort_order' => 3],

            // Cloud
            ['name' => 'Microsoft Azure',   'category' => 'Cloud & Data Engineering',  'proficiency' => 80, 'sort_order' => 1],
            ['name' => 'Linux / Ubuntu',    'category' => 'Cloud & Data Engineering',  'proficiency' => 85, 'sort_order' => 2],
            ['name' => 'Nginx',             'category' => 'Cloud & Data Engineering',  'proficiency' => 78, 'sort_order' => 3],
            ['name' => 'Cloudflare',        'category' => 'Cloud & Data Engineering',  'proficiency' => 80, 'sort_order' => 4],
            ['name' => 'Docker (basics)',   'category' => 'Cloud & Data Engineering',  'proficiency' => 65, 'sort_order' => 5],

            // Tools
            ['name' => 'Git / GitHub',      'category' => 'Tools & Platforms',         'proficiency' => 90, 'sort_order' => 1],
            ['name' => 'VS Code',           'category' => 'Tools & Platforms',         'proficiency' => 95, 'sort_order' => 2],
            ['name' => 'Composer / npm',    'category' => 'Tools & Platforms',         'proficiency' => 88, 'sort_order' => 3],
            ['name' => 'Postman',           'category' => 'Tools & Platforms',         'proficiency' => 85, 'sort_order' => 4],

            // Networking
            ['name' => 'TCP/IP',            'category' => 'Networking & Systems',      'proficiency' => 75, 'sort_order' => 1],
            ['name' => 'DNS / Routing',     'category' => 'Networking & Systems',      'proficiency' => 78, 'sort_order' => 2],
            ['name' => 'Arduino',           'category' => 'Networking & Systems',      'proficiency' => 70, 'sort_order' => 3],
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(['name' => $skill['name'], 'category' => $skill['category']], $skill);
        }
    }
}