<?php 
abstract class DecoradorArma implements Personaje {
    protected $personaje;
    public function __construct(Personaje $personaje) {
        $this->personaje = $personaje;
    }
}
?>