<?php
require_once 'Personaje.php';

class Esqueleto implements Personaje {
    public function atacar() {
        echo "Esqueleto ataca con flechas.\n";
    }
    public function velocidad() {
        echo "Esqueleto tiene velocidad media.\n";
    }
}
?>