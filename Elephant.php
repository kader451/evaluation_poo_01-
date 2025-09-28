<?php
class Elephant extends Animal {
    public function __construct(?string $nom) {
        parent::__construct($nom, "Elephant", "Herbivore");
    }
}
