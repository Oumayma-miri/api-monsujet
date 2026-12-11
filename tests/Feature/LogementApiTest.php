<?php

use App\Models\Equipement;
use App\Models\Logement;
use App\Models\User;
use App\Models\Ville;
use Laravel\Sanctum\Sanctum;

it('lists logements with their public resource structure', function () {
    Logement::factory()->create();

    $this->getJson('/api/logements')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'titre', 'loyer', 'ville', 'equipements', 'proprietaire'],
            ],
            'links',
            'meta',
        ]);
});

it('filters logements by ville slug', function () {
    $tunis = Ville::factory()->create(['nom' => 'Tunis', 'slug' => 'tunis']);
    $sfax = Ville::factory()->create(['nom' => 'Sfax', 'slug' => 'sfax']);

    Logement::factory()->count(2)->for($tunis)->create();
    Logement::factory()->count(3)->for($sfax)->create();

    $this->getJson('/api/logements?ville=tunis')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.ville.slug', 'tunis');
});

it('rejects logement creation without a token', function () {
    $this->postJson('/api/logements', [])
        ->assertUnauthorized();
});

it('forbids updating another users logement', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $logement = Logement::factory()->for($owner)->create();

    Sanctum::actingAs($otherUser);

    $this->putJson("/api/logements/{$logement->id}", [
        'ville_id' => $logement->ville_id,
        'titre' => 'Updated logement',
        'description' => 'Updated description',
        'loyer' => 500,
        'surface' => 20,
        'nombre_chambres' => 2,
        'disponible_le' => '2027-01-15',
        'meuble' => false,
    ])->assertForbidden();
});

it('returns validation errors when creating a logement with invalid data', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/logements', [
        'titre' => '',
        'loyer' => -1,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['titre', 'loyer']);
});

it('creates a logement and synchronizes its equipements', function () {
    $user = User::factory()->create();
    $ville = Ville::factory()->create();
    $equipements = Equipement::factory()->count(2)->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/logements', [
        'ville_id' => $ville->id,
        'titre' => 'Studio lumineux',
        'description' => 'Studio près du campus.',
        'loyer' => 450,
        'surface' => 24,
        'nombre_chambres' => 1,
        'disponible_le' => '2027-01-15',
        'meuble' => true,
        'equipements' => $equipements->pluck('id')->all(),
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.titre', 'Studio lumineux')
        ->assertJsonCount(2, 'data.equipements');

    $logementId = $response->json('data.id');

    $this->assertDatabaseHas('logements', [
        'id' => $logementId,
        'titre' => 'Studio lumineux',
        'user_id' => $user->id,
    ]);

    foreach ($equipements as $equipement) {
        $this->assertDatabaseHas('equipement_logement', [
            'logement_id' => $logementId,
            'equipement_id' => $equipement->id,
        ]);
    }
});
