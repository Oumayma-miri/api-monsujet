<?php

namespace Database\Seeders;

use App\Models\Ville;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VilleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Tunis', 'Sfax', 'Sousse', 'Monastir', 'Bizerte'] as $nom) {
            Ville::query()->create([
                'nom' => $nom,
                'slug' => Str::slug($nom),
            ]);
        }
    }
}
