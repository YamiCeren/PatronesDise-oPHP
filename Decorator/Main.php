<?php
require_once 'Guerrero.php';
require_once 'Mago.php';
require_once 'DecoradorArma.php';
require_once 'Espada.php';
require_once 'Arco.php';

$guerrero = new Espada(new Guerrero());
$mago = new Arco(new Mago());

$guerrero->mostrar();
$mago->mostrar();
?>