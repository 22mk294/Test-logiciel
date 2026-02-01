<?php

use GuzzleHttp\Client;

test('recuperer les taches de la bdd ', function () {
    $client = new Client(['base_uri' => 'http://localhost:8000', 'http_errors' => false]);
    
    $reponse = $client->get('/api/tasks');

    expect($reponse->getStatusCode())->toBe(200);
    $body = json_decode($reponse->getBody(), true);
    expect($body)->toHaveKey('data');
    expect($body['data'])->toBeArray();
});

test('Enregistrer une nouvelle tache', function (){
    $client = new Client(['base_uri' => 'http://localhost:8000', 'http_errors' => false]);

    $reponse = $client->post('/api/tasks', [
        'json' => [
            'title' => 'Nouvelle tache depuis test',
        ]
    ]);

    $body = json_decode($reponse->getBody(), true);
    expect($reponse->getStatusCode())->toBe(201);
    expect($body)->toHaveKey('title');
    expect($body['title'])->toBe('Nouvelle tache depuis test');
    expect($body['is_completed'])->toBeFalse();
    
});

test('renvoi le status 422 pour une tache avec un titre trop court', function (){
    $client = new Client(['base_uri' => 'http://localhost:8000', 'http_errors' => false]);

    $reponse = $client->post('/api/tasks', [
        'json' => [
            'title' => 'abc',
        ]
    ]);

    expect($reponse->getStatusCode())->toBe(422);
    $body = json_decode($reponse->getBody(), true);
    expect($body)->toHaveKey('title');
    expect($body['title'])->toBe('Le titre doit avoir au moins 5 caractères.');
});

test('renvoi 404 pour une route introuvable', function (){
    $client = new Client(['base_uri' => 'http://localhost:8000', 'http_errors' => false]);

    $reponse = $client->get('/api/route-introuvable');

    expect($reponse->getStatusCode())->toBe(404);
});