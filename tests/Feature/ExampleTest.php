<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

// La page d'accueil interroge la base (nombre de salles et d'œuvres).
uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
