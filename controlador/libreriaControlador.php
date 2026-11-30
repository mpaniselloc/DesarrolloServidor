<?php
require_once __DIR__ . '/../modelo/libreriaModel.php';
class libreriaControlador {
    private $libreria;
    public function __construct() {
        $this->libreria = new libreriaModel();
     }
     public function listadoLibros(){
        $libros = $this->libreria->mostrarLibreria();
        include __DIR__ . '/../vista/userVista.php';
     }

}

