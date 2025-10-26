<?php
require_once 'EstrategiaSalida.php';

class Json implements EstrategiaSalida {
    public function mostrar($mensaje) {
        echo json_encode(["mensaje" => $mensaje]) . "\n";
    }
}
?>