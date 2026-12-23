<?php

namespace Database\Seeders;

use App\Models\Pole;
use Illuminate\Database\Seeder;

class PoleSeeder extends Seeder
{
    public function run(): void
    {
        $poles = [
            [
                'name' => 'Pôle de Dakar',
                'slug' => 'dakar',
                'city' => 'Dakar',
                'regions' => ['Dakar'],
                'color' => '#1F2226',
                'map_x' => 0,
                'map_y' => 0,
                'sort_order' => 1,
            ],
            [
                'name' => 'Pôle Nord',
                'slug' => 'nord',
                'city' => 'Saint-Louis',
                'regions' => ['Saint-Louis'],
                'color' => '#00853F',
                'map_x' => 124,
                'map_y' => 83,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pôle Nord-Est',
                'slug' => 'nord-est',
                'city' => 'Matam',
                'regions' => ['Matam'],
                'color' => '#B7791F',
                'map_x' => 431,
                'map_y' => 118,
                'sort_order' => 3,
            ],
            [
                'name' => 'Pôle Est',
                'slug' => 'est',
                'city' => 'Tambacounda',
                'regions' => ['Tambacounda', 'Kédougou'],
                'color' => '#C2410C',
                'map_x' => 392,
                'map_y' => 297,
                'sort_order' => 4,
            ],
            [
                'name' => 'Pôle Sud',
                'slug' => 'sud',
                'city' => 'Ziguinchor',
                'regions' => ['Ziguinchor', 'Sédhiou', 'Kolda'],
                'color' => '#0F766E',
                'map_x' => 145,
                'map_y' => 411,
                'sort_order' => 5,
            ],
            [
                'name' => 'Pôle Centre',
                'slug' => 'centre',
                'city' => 'Kaolack',
                'regions' => ['Kaolack', 'Fatick', 'Kaffrine'],
                'color' => '#C8102E',
                'map_x' => 164,
                'map_y' => 261,
                'sort_order' => 6,
            ],
            [
                'name' => 'Pôle Thiès',
                'slug' => 'thies',
                'city' => 'Thiès',
                'regions' => ['Thiès'],
                'color' => '#1D4ED8',
                'map_x' => 83,
                'map_y' => 200,
                'sort_order' => 7,
            ],
            [
                'name' => 'Pôle Diourbel-Louga',
                'slug' => 'diourbel-louga',
                'city' => 'Diourbel',
                'regions' => ['Diourbel', 'Louga'],
                'color' => '#7E22CE',
                'map_x' => 149,
                'map_y' => 213,
                'sort_order' => 8,
            ],
        ];

        foreach ($poles as $pole) {
            Pole::updateOrCreate(
                ['slug' => $pole['slug']],
                $pole
            );
        }
    }
}
