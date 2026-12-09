<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Feature;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $featOne = Feature::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Feat one',
                'desc' => 'lorem ipsum lorem ipsumlorem ipsumlorem ipsumlorem ipsum',
            ]
        );

        $featOne->images()->create([
            'path' => "features/3.jpg",
            'disk' => 'external',
            'order' => 1,
            'is_primary' => 1,
        ]);

        $featTwo = Feature::updateOrCreate(
            ['id' => 2],
            [
                'title' => 'Feat two',
                'desc' => 'lorem ipsum lorem ipsumlorem ipsumlorem ipsumlorem ipsum',
            ]
        );
        $featTwo->images()->create([
            'path' => "features/4.jpg",
            'disk' => 'external',
            'order' => 1,
            'is_primary' => 1,
        ]);
        $featThree = Feature::updateOrCreate(
            ['id' => 3],
            [
                'title' => 'Feat 3',
                'desc' => 'lorem ipsum lorem ipsumlorem ipsumlorem ipsumlorem ipsum',
            ]
        );
        $featThree->images()->create([
            'path' => "features/2.jpg",
            'disk' => 'external',
            'order' => 1,
            'is_primary' => 1,
        ]);
        $featFour = Feature::updateOrCreate(
            ['id' => 4],
            [
                'title' => 'Feat Four',
                'desc' => 'lorem ipsum lorem ipsumlorem ipsumlorem ipsumlorem ipsum',
            ]
        );
        $featFour->images()->create([
            'path' => "features/5.jpg",
            'disk' => 'external',
            'order' => 1,
            'is_primary' => 1,
        ]);
    }
}
