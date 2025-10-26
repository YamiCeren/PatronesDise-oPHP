<?php
require_once 'Personaje.php';

class Mago implements Personaje {
    public function mostrar() {
        echo "Mago básico.\n";
    }
}
?>