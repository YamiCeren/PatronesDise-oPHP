<?php
require_once 'EstrategiaSalida.php';

class Consola implements EstrategiaSalida {
    public function mostrar($mensaje) {
        echo "Consola: $mensaje\n";
    }
}
?>