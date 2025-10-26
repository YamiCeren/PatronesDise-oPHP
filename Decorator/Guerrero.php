<?php
require_once 'Personaje.php';

class Guerrero implements Personaje {
    public function mostrar() {
        echo "Guerrero básico.\n";
    }
}
?>