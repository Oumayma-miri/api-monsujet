<?php

use App\Models\Equipement;
use App\Models\Logement;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns paginated logements with loaded public relations', function () {
    $user = User::factory()->create(['name' => 'Amine Proprietaire']);
    $ville = Ville::factory()->create(['nom' => 'Sfax', 'slug' => 'sfax']);
    $equipement = Equipement::factory()->create();
    $logement = Logement::factory()
        ->for($user)
        ->for($ville)
        ->create([
            'loyer' => 450.50,
            'disponible_le' => '2026-01-15',
        ]);
    $logement->equipements()->attach($equipement);

    $response = $this->getJson('/api/logements');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [[
                'id',
                'titre',
                'description',
                'loyer',
                'surface',
                'nombre_chambres',
                'meuble',
                'disponible_le',
                'created_at',
                'updated_at',
                'proprietaire' => ['id', 'name'],
                'ville' => ['id', 'nom', 'slug', 'created_at'],
                'equipements' => [['id', 'nom', 'slug']],
            ]],
            'links',
            'meta',
        ])
        ->assertJsonPath('data.0.proprietaire.name', 'Amine Proprietaire')
        ->assertJsonPath('data.0.loyer', 450.5)
        ->assertJsonPath('data.0.disponible_le', '2026-01-15')
        ->assertJsonPath('data.0.ville.slug', 'sfax')
        ->assertJsonPath('data.0.equipements.0.id', $equipement->id)
        ->assertJsonMissingPath('data.0.proprietaire.email')
        ->assertJsonMissingPath('data.0.proprietaire.password');
});

it('filters logements by the exact ville slug', function () {
    $sfax = Ville::factory()->create(['nom' => 'Sfax', 'slug' => 'sfax']);
    $otherVille = Ville::factory()->create(['nom' => 'Sfax Nord', 'slug' => 'sfax-nord']);

    Logement::factory()->for($sfax)->create();
    Logement::factory()->for($otherVille)->create();

    $response = $this->getJson('/api/logements?ville=sfax');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.ville.slug', 'sfax');
});

it('returns a logement with its relations', function () {
    $logement = Logement::factory()->create();

    $response = $this->getJson("/api/logements/{$logement->id}");

    $response->assertOk()
        ->assertJsonPath('data.id', $logement->id)
        ->assertJsonPath('data.proprietaire.id', $logement->user_id)
        ->assertJsonPath('data.ville.id', $logement->ville_id)
        ->assertJsonPath('data.equipements', []);
});

it('returns villes with logement counts in name order', function () {
    $tunis = Ville::factory()->create(['nom' => 'Tunis', 'slug' => 'tunis']);
    $sfax = Ville::factory()->create(['nom' => 'Sfax', 'slug' => 'sfax']);

    Logement::factory()->count(2)->for($sfax)->create();
    Logement::factory()->for($tunis)->create();

    $response = $this->getJson('/api/villes');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [['id', 'nom', 'slug', 'logements_count', 'created_at']],
            'links',
            'meta',
        ])
        ->assertJsonPath('data.0.slug', 'sfax')
        ->assertJsonPath('data.0.logements_count', 2)
        ->assertJsonPath('data.1.slug', 'tunis')
        ->assertJsonPath('data.1.logements_count', 1);
});

it('returns a ville with its logement count', function () {
    $ville = Ville::factory()->create();
    Logement::factory()->count(2)->for($ville)->create();

    $response = $this->getJson("/api/villes/{$ville->id}");

    $response->assertOk()
        ->assertJsonPath('data.id', $ville->id)
        ->assertJsonPath('data.logements_count', 2);
});

it('returns JSON 404 responses for unknown logements and villes', function () {
    $this->getJson('/api/logements/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);

    $this->getJson('/api/villes/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
