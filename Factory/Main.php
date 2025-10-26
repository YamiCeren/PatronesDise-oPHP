<?php
require_once 'PersonajeFactory.php';

$nivel = 'dificil'; // Cambia a 'facil' para probar
$personaje = PersonajeFactory::crearPersonaje($nivel);
$personaje->atacar();
$personaje->velocidad();
?>