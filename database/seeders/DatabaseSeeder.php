<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Amine Proprietaire',
            'email' => 'amine@example.com',
        ]);

        User::factory()->create([
            'name' => 'Sara Proprietaire',
            'email' => 'sara@example.com',
        ]);

        $this->call([
            VilleSeeder::class,
            EquipementSeeder::class,
            LogementSeeder::class,
        ]);
    }
}
