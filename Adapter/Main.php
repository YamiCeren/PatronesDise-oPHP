<?php 
require_once 'ArchivoWin7.php';
require_once 'AdaptadorWin10.php';

$archivoViejo = new ArchivoWin7();
$adaptador = new AdaptadorWin10($archivoViejo);
$adaptador->abrir("Word");
?>