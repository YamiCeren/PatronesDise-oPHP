<?php
require_once 'Consola.php';
require_once 'Json.php';
require_once 'Txt.php';
require_once 'Mensaje.php';

$mensaje = new Mensaje(new Consola());
$mensaje->mostrar("Hola desde consola");

$mensaje = new Mensaje(new Json());
$mensaje->mostrar("Hola en JSON");

$mensaje = new Mensaje(new Txt());
$mensaje->mostrar("Hola en archivo TXT");
?>