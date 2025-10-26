<?php
require_once 'Personaje.php';

class Zombi implements Personaje {
    public function atacar() {
        echo "Zombi ataca con mordida.\n";
    }

    public function velocidad() {
        echo "Zombi tiene velocidad lenta.\n";
    }
}
?>