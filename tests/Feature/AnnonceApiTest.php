<?php

use App\Models\User;
use App\Models\Materiel;
use App\Models\CategorieMateriel;
use App\Models\Caracteristique;
use Laravel\Sanctum\Sanctum;

// Test 1 : la liste des matériels renvoie 200
// avec la structure JSON attendue.
test('la liste des materiels retourne 200 et la structure attendue', function () {

    $categorie = CategorieMateriel::factory()->create([
        'nom' => 'Matériel optique',
        'slug' => 'materiel-optique',
    ]);

    Materiel::factory()->create([
        'categorie_materiel_id' => $categorie->id,
    ]);

    $response = $this->getJson('/api/materiels');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'nom',
                    'description',
                    'marque',
                    'numero_inventaire',
                    'quantite',
                    'date_acquisition',
                    'disponible',
                    'categorie_materiel',
                    'caracteristiques',
                ],
            ],
            'links',
            'meta',
        ]);
});


// Test 2 : le filtre retourne uniquement
// les matériels de la catégorie demandée.
test('le filtre retourne uniquement les materiels de la categorie demandee', function () {

    $categorie1 = CategorieMateriel::factory()->create([
        'nom' => 'Catégorie optique',
        'slug' => 'categorie-optique',
    ]);

    $categorie2 = CategorieMateriel::factory()->create([
        'nom' => 'Catégorie électrique',
        'slug' => 'categorie-electrique',
    ]);

    Materiel::factory()->create([
        'categorie_materiel_id' => $categorie1->id,
    ]);

    Materiel::factory()->create([
        'categorie_materiel_id' => $categorie2->id,
    ]);

    $response = $this->getJson('/api/materiels?categorie_materiel=categorie-optique');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.categorie_materiel.slug', 'categorie-optique');
});


// Test 3 : une création sans jeton retourne 401.
test('la creation sans authentification retourne 401', function () {

    $response = $this->postJson('/api/materiels', []);

    $response->assertUnauthorized();
});


// Test 4 : un utilisateur ne peut pas modifier
// le matériel appartenant à un autre utilisateur.
test('un utilisateur ne peut pas modifier le materiel d un autre utilisateur', function () {

    $proprietaire = User::factory()->create();
    $autreUtilisateur = User::factory()->create();

    $categorie = CategorieMateriel::factory()->create([
        'nom' => 'Matériel de laboratoire',
        'slug' => 'materiel-laboratoire',
    ]);

    $materiel = Materiel::factory()->create([
        'user_id' => $proprietaire->id,
        'categorie_materiel_id' => $categorie->id,
    ]);

    Sanctum::actingAs($autreUtilisateur);

    $response = $this->putJson('/api/materiels/' . $materiel->id, [
        'nom' => 'Modification interdite',
    ]);

    $response->assertForbidden();
});


// Test 5 : une création avec un corps invalide retourne 422.
test('la creation avec des donnees invalides retourne 422', function () {

    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/materiels', []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors([
            'nom',
            'numero_inventaire',
            'quantite',
            'categorie_materiel_id',
        ]);
});


// Test 6 : une création valide retourne 201
// et enregistre le matériel et ses caractéristiques en base.
test('la creation valide enregistre le materiel et ses caracteristiques', function () {

    $user = User::factory()->create();

    $categorie = CategorieMateriel::factory()->create([
        'nom' => 'Verrerie',
        'slug' => 'verrerie-test',
    ]);

    $caracteristique = Caracteristique::factory()->create([
        'nom' => 'Caractéristique test',
    ]);

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/materiels', [
        'nom' => 'Bécher de test',
        'description' => 'Bécher gradué pour les tests',
        'marque' => 'Test',
        'numero_inventaire' => 'INV-TEST-B6-001',
        'quantite' => 5,
        'date_acquisition' => '2026-12-04',
        'disponible' => true,
        'categorie_materiel_id' => $categorie->id,
        'caracteristiques' => [$caracteristique->id],
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.nom', 'Bécher de test');

    $materielId = $response->json('data.id');

    $this->assertDatabaseHas('materiels', [
        'id' => $materielId,
        'nom' => 'Bécher de test',
        'user_id' => $user->id,
        'categorie_materiel_id' => $categorie->id,
    ]);

    $this->assertDatabaseHas('caracteristique_materiel', [
        'materiel_id' => $materielId,
        'caracteristique_id' => $caracteristique->id,
    ]);
});
// Test 7 : le filtre retourne uniquement
// les matériels possédant la caractéristique demandée.
test('le filtre retourne uniquement les materiels de la caracteristique demandee', function () {

    $categorie = CategorieMateriel::factory()->create();

    $caracteristique = Caracteristique::factory()->create([
        'nom' => 'Électrique',
        'slug' => 'electrique',
    ]);

    $autreCaracteristique = Caracteristique::factory()->create([
        'nom' => 'Optique',
        'slug' => 'optique',
    ]);

    $materiel1 = Materiel::factory()->create([
        'categorie_materiel_id' => $categorie->id,
    ]);

    $materiel2 = Materiel::factory()->create([
        'categorie_materiel_id' => $categorie->id,
    ]);

    $materiel1->caracteristiques()->attach($caracteristique->id);

    $materiel2->caracteristiques()->attach($autreCaracteristique->id);

    $response = $this->getJson('/api/materiels?caracteristique=electrique');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $materiel1->id);
});
// Test 8 : le filtre retourne uniquement les sous-categories
// de la categorie parente demandee.
test('le filtre retourne uniquement les sous categories de la categorie parente', function () {

    $parent = CategorieMateriel::factory()->create([
        'nom' => 'Materiel scientifique',
        'slug' => 'materiel-scientifique',
        'parent_id' => null,
    ]);

    $enfant1 = CategorieMateriel::factory()->create([
        'nom' => 'Microscopes',
        'slug' => 'microscopes',
        'parent_id' => $parent->id,
    ]);

    CategorieMateriel::factory()->create([
        'nom' => 'Balances',
        'slug' => 'balances',
        'parent_id' => $parent->id,
    ]);

    CategorieMateriel::factory()->create([
        'nom' => 'Verrerie',
        'slug' => 'verrerie',
        'parent_id' => null,
    ]);

    $response = $this->getJson('/api/categorie-materiels?parent_id=' . $parent->id);

    $response->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment([
            'id' => $enfant1->id,
            'slug' => 'microscopes',
        ]);
});
