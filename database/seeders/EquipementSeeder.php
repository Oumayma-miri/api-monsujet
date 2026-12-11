<?php

namespace Database\Seeders;

use App\Models\Equipement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EquipementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Wifi', 'Climatisation', 'Parking', 'Machine à laver', 'Chauffage', 'Ascenseur'] as $nom) {
            Equipement::query()->create([
                'nom' => $nom,
                'slug' => Str::slug($nom),
            ]);
        }
    }
}
