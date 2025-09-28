<?php

class Animal {
    public ?string $nom;
    public string $espece;
    public string $regime;

    public function __construct(?string $nom, string $espece, string $regime) {
        $this->nom = $nom;
        $this->espece = $espece;
        $this->regime = $regime;
    }

    public function faireLeShow(): void {
        if ($this->nom) {
            echo "Cet animal {$this->regime} qui est un {$this->espece} et qui s'appelle {$this->nom} fait le show \n";
        }
    }

    public function donnerNaissance(): void {
        if ($this->nom) {
            echo "Le {$this->espece} {$this->nom} vient donner naissance à un bébé {$this->espece} .\n";
        } else {
            echo "Un {$this->espece} vient donner naissance à un bébé {$this->espece} .\n";
        }
    }
}