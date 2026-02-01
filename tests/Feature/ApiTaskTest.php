<?php

use TaskFlow\TaskController;
use TaskFlow\TaskRepository;

beforeEach(function () {
    $this->pdo = new PDO('sqlite::memory:');
    $this->repository = new TaskRepository($this->pdo);
    $this->controller = new TaskController($this->repository);
});

describe('API Task Functionality', function () {

    test("renvoie 201 à la création d'une tache via API", function (){
        $payload = [
            "title" => "Test d'API"
        ];
        $response = $this->controller->store($payload);

        expect($response['status'])->toBe(201);
        expect($response['title'])->toBe("Test d'API");
        expect($this->repository->getAll())->toHaveCount(1);
    });

    test("renvoie 422 à la création d'une tache via API", function (){
        $payload = [
            "title" => ""
        ];
        $response = $this->controller->store($payload);

        expect($response['status'])->toBe(422);
        expect($response['title'])->toContain("Le titre ne peut pas être vide.");
        expect($this->repository->getAll())->toHaveCount(0);
    });

    test('L\'utilisateur peut récupérer toutes les tâches via API', function () {
        $this->controller->store(['title' => 'Tâche 1']);
        $this->controller->store(['title' => 'Tâche 2']);

        $response = $this->controller->index();

        expect($response['data'])->toHaveCount(2);
        expect($response['data'][0]->getTitle())->toBe('Tâche 1');
        expect($response['data'][1]->getTitle())->toBe('Tâche 2');
    });
});
