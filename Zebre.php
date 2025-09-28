<?php
class Zebre extends Animal {
    public function __construct(?string $nom) {
        parent::__construct($nom, "Zebre", "Herbivore");
    }
}
