<?php

require_once __DIR__ . '/Animal.php';
require_once __DIR__ . '/Lion.php';
require_once __DIR__ . '/Zebre.php';
require_once __DIR__ . '/Elephant.php';
require_once __DIR__ . '/Visiteurs.php';
require_once __DIR__ . '/Zoo.php';


$zoo = new Zoo();

$visiteurs = [
    new Visiteur("Pierre"),
    new Visiteur("Loic"),
    new Visiteur("Yannick"),
    new Visiteur("Yassine"),
    new Visiteur("Enzo"),
];

foreach ($visiteurs as $visiteur) {
    $zoo->vendreBillet($visiteur);
}

// Simule une livraison d'animaux
$animals = [
    new Animal("Simba", "Lion", "Carnivore"),
    new Animal("Shere Khan", "Tigre", "Carnivore"),
    new Animal("LouLou", "Girafe", "Herbivore"),
];

$zoo->livraison($animals);
$zoo->ouvrirZoo();

foreach ($zoo->getVisiteurs() as $visiteur) {
    echo "====================={$visiteur->nom} commence son parcours ==================\n";

    foreach ($zoo->getAnimals() as $animal) {
        $animal->faireLeShow();
        echo "\n";
    }

    echo "=============== Fin de parcours pour {$visiteur->nom} ===============\n";
}


echo "\n--- Résumé ---\n";

echo "Visiteurs enregistrés : " . count($zoo->getVisiteurs()) . "\n";
foreach ($zoo->getVisiteurs() as $v) {
    echo "- {$v->nom}\n";
}

echo "Animaux présents : " . count($zoo->getAnimals()) . "\n";
foreach ($zoo->getAnimals() as $a) {
    $nom = $a->nom ?? 'sans nom';
    echo "- {$a->espece} : {$nom}\n";
}
