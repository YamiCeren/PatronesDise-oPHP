<?php
class Arco extends DecoradorArma {
    public function mostrar() {
        $this->personaje->mostrar();
        echo "Equipado con arco.\n";
    }
}
?>