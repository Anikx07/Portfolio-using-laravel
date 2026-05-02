<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Web Development', 'slug' => 'web-development',  'icon' => '🌐', 'sort_order' => 1],
            ['name' => 'Applications',    'slug' => 'applications',      'icon' => '📱', 'sort_order' => 2],
            ['name' => 'Publications',    'slug' => 'publications',      'icon' => '📄', 'sort_order' => 3],
            ['name' => 'Others',          'slug' => 'others',            'icon' => '⚙️', 'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}