<?php
require_once 'EstrategiaSalida.php';

class Txt implements EstrategiaSalida {
    public function mostrar($mensaje) {
        file_put_contents("salida.txt", $mensaje);
        echo "Mensaje guardado en salida.txt\n";
    }
}
?>