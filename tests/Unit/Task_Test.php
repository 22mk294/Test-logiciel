<?php
//l'utilisateur doit marquer une tache comme complete
use TaskFlow\Task;

describe("F.1.3 L'utilisateur doit pouvoir marquer une tâche comme complétée.", function () {
    test("Cas de base : La tache non completee à la création", function () {
        $task = new Task("Apprend Pest");
        
        expect($task->isCompleted())->toBeFalse();
    });

    test("Cas de base : Lorsqu'on marque la tache comme complétée, marquer une tache complétée", function () {
        $task = new Task("Utiliser ");
        $task->complete();
        expect($task->isCompleted())->toBeTrue();
    });
});

describe("NF.2.2.2 : Validation du titre (Cas de base, Limites & Exceptions)", function () {
    /**
     * class d'equivalence :
     * 
     * titre ayant 5 à 255 caractere = valide  ex: "Saluer Joel"
     * titre ayant 0 à 4 caractere = invalide ex: cas "ICI"
     * titre ayant plus de 255 caractere = invalide  ex ; cas str_repeat("a", 306)
     */
    
    test("Cas de base : Titre valide (5 à 255 caractères)", function () {
        $task = new Task("Saluer Joel");
        expect($task->getTitle())->toBe("Saluer Joel");
    });

    test("Cas de base : Titre invalide (trop court, ex: 3 caractères)", function () {
        expect(fn() => new Task("ICI"))->toThrow(\InvalidArgumentException::class, "Le titre doit avoir au moins 5 caractères.");
    });

    test("Cas de base : Titre invalide (trop long, ex: 306 caractères)", function () {
        $longTitle = str_repeat("a", 306);
        expect(fn() => new Task($longTitle))->toThrow(\InvalidArgumentException::class, "Le titre ne peut pas dépasser 255 caractères.");
    });

    /**
     * cas limite  :
     * cas 1: ""
     * cas 2: "1234"
     * cas 3: "12345"
     * cas 4: str_repeat("a", 255)
     * cas 5: str_repeat("a", 256)
     */

    test("Cas limite 1 : Titre vide", function () {
        expect(fn() => new Task(""))->toThrow(\InvalidArgumentException::class, "Le titre ne peut pas être vide.");
    });

    test("Cas limite 2 : Titre de 4 caractères", function () {
        expect(fn() => new Task("1234"))->toThrow(\InvalidArgumentException::class, "Le titre doit avoir au moins 5 caractères.");
    });

    test("Cas limite 3 : Titre de 5 caractères", function () {
        $title = "12345";
        $task = new Task($title);
        expect($task->getTitle())->toBe($title);
    });

    test("Cas limite 4 : Titre de 255 caractères", function () {
        $title = str_repeat("a", 255);
        $task = new Task($title);
        expect($task->getTitle())->toBe($title);
    });

    test("Cas limite 5 : Titre de 256 caractères", function () {
        $title = str_repeat("a", 256);
        expect(fn() => new Task($title))->toThrow(\InvalidArgumentException::class, "Le titre ne peut pas dépasser 255 caractères.");
    });

    /**
     * cas d'exception :
     * titre ayant seulement des espaces = invalide
     */
    test("Cas d'exception : Titre composé uniquement d'espaces", function () {
        expect(fn() => new Task("   "))->toThrow(\InvalidArgumentException::class, "Le titre ne peut pas être vide.");
    });
});
