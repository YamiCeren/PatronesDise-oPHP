<?php 
class AdaptadorWin10 {
    private $archivoWin7;

    public function __construct(ArchivoWin7 $archivoWin7) {
        $this->archivoWin7 = $archivoWin7;
    }

    public function abrir($tipo) {
        echo "Adaptando archivo para Windows 10...\n";
        $this->archivoWin7->abrirArchivo($tipo);
    }
}
?>