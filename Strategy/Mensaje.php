<?php
class Mensaje {
    private $estrategia;

    public function __construct(EstrategiaSalida $estrategia) {
        $this->estrategia = $estrategia;
    }

    public function mostrar($mensaje) {
        $this->estrategia->mostrar($mensaje);
    }
}
?>