<?php
class Lion extends Animal {
    public function __construct(?string $nom) {
        parent::__construct($nom, "Lion", "Carnivore");
    }
}