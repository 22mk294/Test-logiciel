<?php

use TaskFlow\Task;
use TaskFlow\TaskRepository;

beforeEach(function(){
    $this->pdo = new PDO('sqlite::memory:');
    $this->taskRepository = new TaskRepository($this->pdo);
});

describe('F.1.1 : L\'utilisateur doit pouvoir créer une nouvelle tâche', function () {
    test('Cas de base : Créer une nouvelle tache dans la bdd', function () {
        // ÉTANT DONNÉ un titre de tâche valide (entre 5 et 255 caractères)
        $task = new Task("Faire les courses");
        
        $this->taskRepository->save($task);
    
        $tasks = $this->taskRepository->getAll();
        expect($tasks)->toHaveCount(1);
        expect($tasks[0]->getTitle())->toBe("Faire les courses");
        expect($tasks[0]->isCompleted())->toBeFalse();
    });

});

describe('F.1.2 : L\'utilisateur doit pouvoir consulter les taches', function () {
    test('Cas de base : renvoie toutes les 3 taches enregistrées dans la bdd', function () {
        //Cas de base : renvoie toutes les 3 taches enregistrées dans la bdd
        $task1 = new Task("Faire les courses");
        $this->taskRepository->save($task1);
        
        $task2 = new Task("Laver la voiture");
        $this->taskRepository->save($task2);
        
        $task3 = new Task("Sortir le chien");
        $this->taskRepository->save($task3);

        $tasks = $this->taskRepository->getAll();
        
        expect($tasks)->toHaveCount(3);
        expect($tasks[0]->getTitle())->toBe("Faire les courses");
        expect($tasks[1]->getTitle())->toBe("Laver la voiture");
        expect($tasks[2]->getTitle())->toBe("Sortir le chien");
    });
});
