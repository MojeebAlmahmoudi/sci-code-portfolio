<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillsSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Frontend
            [
                'name'        => json_encode(['en' => 'Vue.js',       'ar' => 'Vue.js']),
                'category'    => 'frontend',
                'proficiency' => 92,
                'icon'        => '⚡',
                'color'       => '#42b883',
                'sort_order'  => 1,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'React',        'ar' => 'React']),
                'category'    => 'frontend',
                'proficiency' => 85,
                'icon'        => '⚛️',
                'color'       => '#61dafb',
                'sort_order'  => 2,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'Tailwind CSS', 'ar' => 'Tailwind CSS']),
                'category'    => 'frontend',
                'proficiency' => 90,
                'icon'        => '🎨',
                'color'       => '#38bdf8',
                'sort_order'  => 3,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'TypeScript',   'ar' => 'TypeScript']),
                'category'    => 'frontend',
                'proficiency' => 80,
                'icon'        => '📘',
                'color'       => '#3178c6',
                'sort_order'  => 4,
                'is_visible'  => true,
            ],
            // Backend
            [
                'name'        => json_encode(['en' => 'Laravel',      'ar' => 'Laravel']),
                'category'    => 'backend',
                'proficiency' => 95,
                'icon'        => '🔴',
                'color'       => '#ff2d20',
                'sort_order'  => 5,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'PHP',          'ar' => 'PHP']),
                'category'    => 'backend',
                'proficiency' => 93,
                'icon'        => '🐘',
                'color'       => '#777bb4',
                'sort_order'  => 6,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'Node.js',      'ar' => 'Node.js']),
                'category'    => 'backend',
                'proficiency' => 75,
                'icon'        => '🟢',
                'color'       => '#339933',
                'sort_order'  => 7,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'MySQL',        'ar' => 'MySQL']),
                'category'    => 'backend',
                'proficiency' => 88,
                'icon'        => '🗄️',
                'color'       => '#00758f',
                'sort_order'  => 8,
                'is_visible'  => true,
            ],
            // Tools
            [
                'name'        => json_encode(['en' => 'Git & GitHub',  'ar' => 'Git & GitHub']),
                'category'    => 'tools',
                'proficiency' => 90,
                'icon'        => '🐙',
                'color'       => '#f05032',
                'sort_order'  => 9,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'Docker',        'ar' => 'Docker']),
                'category'    => 'tools',
                'proficiency' => 70,
                'icon'        => '🐳',
                'color'       => '#2496ed',
                'sort_order'  => 10,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'Figma',         'ar' => 'Figma']),
                'category'    => 'tools',
                'proficiency' => 78,
                'icon'        => '🎭',
                'color'       => '#f24e1e',
                'sort_order'  => 11,
                'is_visible'  => true,
            ],
            // Soft Skills
            [
                'name'        => json_encode(['en' => 'Problem Solving', 'ar' => 'حل المشكلات']),
                'category'    => 'soft',
                'proficiency' => 95,
                'icon'        => '🧠',
                'color'       => '#a855f7',
                'sort_order'  => 12,
                'is_visible'  => true,
            ],
            [
                'name'        => json_encode(['en' => 'Team Work',       'ar' => 'العمل الجماعي']),
                'category'    => 'soft',
                'proficiency' => 92,
                'icon'        => '🤝',
                'color'       => '#ec4899',
                'sort_order'  => 13,
                'is_visible'  => true,
            ],
        ];

        foreach ($skills as $skill) {
            DB::table('skills')->insert(array_merge($skill, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
