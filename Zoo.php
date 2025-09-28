<?php
class Zoo{
private array $animals = [];
private array $visiteurs = [];

public function vendreBillet(Visiteur $visiteur): void{
$this->visiteurs[] = $visiteur;
echo "Vente de billet au visiteur $visiteur->nom.\n";
}

public function livraison(array $animals): void {
      $nb = count($animals);
           echo "Une livraison de {$nb} animaux a été effectuée.\n";
 foreach($animals as $animal){
$this->animals[] = $animal;
}
}

public function ouvrirZoo(): void {
    echo "Les portes du Zoo sont désormais ouvertes.\n";
}


    public function getAnimals(): array{
        return $this->animals;
    }

    public function getVisiteurs(): array{
        return $this->visiteurs;
    }
}

