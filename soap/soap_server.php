<?php
// Servicio SOAP para que el proveedor de LibroSphere gestione el catálogo de libros
require_once __DIR__ . '/../modelo/libreriaModel.php';

class LibreriaService
{
    private $libreria;

    public function __construct()
    {
        $this->libreria = new libreriaModel();
    }

    // Devuelve todos los libros del catálogo
    public function listarLibros()
    {
        return $this->libreria->listarLibros();
    }

    // Añade un libro nuevo (la portada siempre será portada_1.png)
    public function anadirLibro($isbn, $titulo, $autor)
    {
        return $this->libreria->anadirLibro($isbn, $titulo, $autor);
    }

    // Elimina un libro a partir de su ISBN
    public function eliminarLibro($isbn)
    {
        return $this->libreria->eliminarLibro($isbn);
    }
}

$options = ['uri' => 'http://localhost/biblioteca/soap/soap_server.php']; //nombre que identifica el servicio
$server = new SoapServer(null, $options);
$server->setClass('LibreriaService');

// Seguridad: solo el proveedor puede usar el servicio.
// El cliente envía usuario y clave (opciones login y password del SoapClient) y llegan
// a PHP_AUTH_USER y PHP_AUTH_PW. La clave se compara en sha256 con la de config.ini.
$config = parse_ini_file(__DIR__ . '/../config.ini');
$usuario = isset($_SERVER['PHP_AUTH_USER']) ? $_SERVER['PHP_AUTH_USER'] : '';
$clave = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : '';

if ($usuario === $config['soap_usuario'] && hash_equals($config['soap_clave'], hash('sha256', $clave))) {
    $server->handle(); //recibe la petición SOAP, llama al método pedido y devuelve la respuesta
} else {
    // Devuelve un error SOAP (SoapFault) al cliente sin ejecutar nada
    $server->fault('Client', 'Acceso no autorizado: usuario o clave del proveedor incorrectos.');
}
