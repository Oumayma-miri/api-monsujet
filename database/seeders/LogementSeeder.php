<?php

namespace Database\Seeders;

use App\Models\Equipement;
use App\Models\Logement;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Database\Seeder;

class LogementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds = User::query()->pluck('id');
        $villeIds = Ville::query()->pluck('id');
        $equipementIds = Equipement::query()->pluck('id');

        foreach (range(1, 24) as $index) {
            $factory = Logement::factory();

            if ($index > 18) {
                $factory = $factory->meuble();
            }

            $logement = $factory->create([
                'user_id' => $userIds->random(),
                'ville_id' => $villeIds->random(),
            ]);

            $logement->equipements()->attach(
                $equipementIds->random(fake()->numberBetween(1, 3)),
            );
        }
    }
}
