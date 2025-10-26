<?php
class Espada extends DecoradorArma {
    public function mostrar() {
        $this->personaje->mostrar();
        echo "Equipado con espada.\n";
    }
}
?>