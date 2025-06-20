<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Catégories principales
        $mainCategories = [
            [
                'name' => 'Musique',
                'description' => 'Concerts, festivals de musique, spectacles musicaux',
                'icon' => 'fas fa-music',
                'color' => '#e74c3c'
            ],
            [
                'name' => 'Sport',
                'description' => 'Événements sportifs, compétitions, matchs',
                'icon' => 'fas fa-futbol',
                'color' => '#27ae60'
            ],
            [
                'name' => 'Culture',
                'description' => 'Théâtre, expositions, événements culturels',
                'icon' => 'fas fa-theater-masks',
                'color' => '#8e44ad'
            ],
            [
                'name' => 'Business',
                'description' => 'Conférences, séminaires, networking',
                'icon' => 'fas fa-briefcase',
                'color' => '#2c3e50'
            ],
            [
                'name' => 'Technologie',
                'description' => 'Conférences tech, hackathons, meetups',
                'icon' => 'fas fa-laptop-code',
                'color' => '#3498db'
            ],
            [
                'name' => 'Éducation',
                'description' => 'Formations, ateliers, cours en ligne',
                'icon' => 'fas fa-graduation-cap',
                'color' => '#f39c12'
            ],
            [
                'name' => 'Santé & Bien-être',
                'description' => 'Yoga, fitness, conférences santé',
                'icon' => 'fas fa-heart',
                'color' => '#e67e22'
            ],
            [
                'name' => 'Gastronomie',
                'description' => 'Festivals culinaires, dégustations, cours de cuisine',
                'icon' => 'fas fa-utensils',
                'color' => '#d35400'
            ],
            [
                'name' => 'Art & Design',
                'description' => 'Expositions artistiques, ateliers créatifs',
                'icon' => 'fas fa-palette',
                'color' => '#9b59b6'
            ],
            [
                'name' => 'Gaming',
                'description' => 'Tournois e-sport, conventions gaming',
                'icon' => 'fas fa-gamepad',
                'color' => '#34495e'
            ]
        ];

        // Créer les catégories principales
        foreach ($mainCategories as $categoryData) {
            $categoryData['slug'] = Str::slug($categoryData['name']);
            $category = Category::create($categoryData);

            // Ajouter des sous-catégories pour certaines catégories
            $this->createSubcategories($category);
        }
    }

    /**
     * Créer des sous-catégories pour certaines catégories principales
     */
    private function createSubcategories(Category $parentCategory): void
    {
        $subcategories = [];

        switch ($parentCategory->name) {
            case 'Musique':
                $subcategories = [
                    ['name' => 'Rock', 'icon' => 'fas fa-guitar', 'color' => '#e74c3c'],
                    ['name' => 'Jazz', 'icon' => 'fas fa-saxophone', 'color' => '#f39c12'],
                    ['name' => 'Électronique', 'icon' => 'fas fa-headphones', 'color' => '#9b59b6'],
                    ['name' => 'Classique', 'icon' => 'fas fa-violin', 'color' => '#2c3e50'],
                    ['name' => 'Hip-Hop', 'icon' => 'fas fa-microphone', 'color' => '#34495e'],
                    ['name' => 'Pop', 'icon' => 'fas fa-star', 'color' => '#e91e63']
                ];
                break;

            case 'Sport':
                $subcategories = [
                    ['name' => 'Football', 'icon' => 'fas fa-futbol', 'color' => '#27ae60'],
                    ['name' => 'Basketball', 'icon' => 'fas fa-basketball-ball', 'color' => '#f39c12'],
                    ['name' => 'Tennis', 'icon' => 'fas fa-tennis-ball', 'color' => '#e74c3c'],
                    ['name' => 'Course à pied', 'icon' => 'fas fa-running', 'color' => '#3498db'],
                    ['name' => 'Natation', 'icon' => 'fas fa-swimmer', 'color' => '#1abc9c'],
                    ['name' => 'Cyclisme', 'icon' => 'fas fa-bicycle', 'color' => '#95a5a6']
                ];
                break;

            case 'Culture':
                $subcategories = [
                    ['name' => 'Théâtre', 'icon' => 'fas fa-theater-masks', 'color' => '#8e44ad'],
                    ['name' => 'Cinéma', 'icon' => 'fas fa-film', 'color' => '#2c3e50'],
                    ['name' => 'Littérature', 'icon' => 'fas fa-book', 'color' => '#d35400'],
                    ['name' => 'Histoire', 'icon' => 'fas fa-landmark', 'color' => '#7f8c8d'],
                    ['name' => 'Photographie', 'icon' => 'fas fa-camera', 'color' => '#34495e']
                ];
                break;

            case 'Business':
                $subcategories = [
                    ['name' => 'Marketing', 'icon' => 'fas fa-bullhorn', 'color' => '#e74c3c'],
                    ['name' => 'Finance', 'icon' => 'fas fa-chart-line', 'color' => '#27ae60'],
                    ['name' => 'Entrepreneuriat', 'icon' => 'fas fa-rocket', 'color' => '#f39c12'],
                    ['name' => 'Management', 'icon' => 'fas fa-users-cog', 'color' => '#3498db'],
                    ['name' => 'Vente', 'icon' => 'fas fa-handshake', 'color' => '#9b59b6']
                ];
                break;

            case 'Technologie':
                $subcategories = [
                    ['name' => 'Intelligence Artificielle', 'icon' => 'fas fa-robot', 'color' => '#3498db'],
                    ['name' => 'Développement Web', 'icon' => 'fas fa-code', 'color' => '#27ae60'],
                    ['name' => 'Cybersécurité', 'icon' => 'fas fa-shield-alt', 'color' => '#e74c3c'],
                    ['name' => 'Data Science', 'icon' => 'fas fa-chart-bar', 'color' => '#f39c12'],
                    ['name' => 'Mobile', 'icon' => 'fas fa-mobile-alt', 'color' => '#9b59b6'],
                    ['name' => 'Blockchain', 'icon' => 'fas fa-link', 'color' => '#1abc9c']
                ];
                break;

            case 'Santé & Bien-être':
                $subcategories = [
                    ['name' => 'Yoga', 'icon' => 'fas fa-spa', 'color' => '#27ae60'],
                    ['name' => 'Méditation', 'icon' => 'fas fa-leaf', 'color' => '#2ecc71'],
                    ['name' => 'Fitness', 'icon' => 'fas fa-dumbbell', 'color' => '#e74c3c'],
                    ['name' => 'Nutrition', 'icon' => 'fas fa-apple-alt', 'color' => '#f39c12'],
                    ['name' => 'Développement personnel', 'icon' => 'fas fa-brain', 'color' => '#9b59b6']
                ];
                break;

            case 'Gaming':
                $subcategories = [
                    ['name' => 'E-sport', 'icon' => 'fas fa-trophy', 'color' => '#f39c12'],
                    ['name' => 'RPG', 'icon' => 'fas fa-dragon', 'color' => '#8e44ad'],
                    ['name' => 'FPS', 'icon' => 'fas fa-crosshairs', 'color' => '#e74c3c'],
                    ['name' => 'Stratégie', 'icon' => 'fas fa-chess', 'color' => '#2c3e50'],
                    ['name' => 'Indé', 'icon' => 'fas fa-heart', 'color' => '#e91e63']
                ];
                break;
        }

        // Créer les sous-catégories
        foreach ($subcategories as $subData) {
            $subData['parent_id'] = $parentCategory->id;
            $subData['slug'] = Str::slug($subData['name']);
            $subData['description'] = $subData['description'] ?? "Événements liés à " . strtolower($subData['name']);

            Category::create($subData);
        }
    }
}
