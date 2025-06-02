<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Conférences', 'slug' => 'conferences', 'icon' => 'fas fa-microphone', 'color' => '#3498db'],
            ['name' => 'Concerts', 'slug' => 'concerts', 'icon' => 'fas fa-music', 'color' => '#e74c3c'],
            ['name' => 'Formations', 'slug' => 'formations', 'icon' => 'fas fa-graduation-cap', 'color' => '#27ae60'],
            ['name' => 'Networking', 'slug' => 'networking', 'icon' => 'fas fa-users', 'color' => '#f39c12'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
