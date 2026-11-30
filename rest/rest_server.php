<?php
// Servicio REST para las librerías asociadas a LibroSphere
// GET rest_server.php          -> catálogo completo
// GET rest_server.php/{isbn}   -> un libro por su ISBN
require_once __DIR__ . '/../modelo/libreriaModel.php';

header("Content-Type: application/json");
// Permite que las webs de las librerías asociadas (otros dominios) puedan consultar la API
header("Access-Control-Allow-Origin: *");

$method = $_SERVER['REQUEST_METHOD'];
$pathInfo = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : null;
$request = $pathInfo ? explode('/', trim($pathInfo, '/')) : [];

$libreria = new libreriaModel();

// Solo se permite consultar (GET), las librerías asociadas no pueden modificar el catálogo
if ($method === 'GET') {
    $isbn = isset($request[0]) ? $request[0] : null;

    if ($isbn === null || $isbn === '') {
        // Catálogo completo
        echo json_encode($libreria->listarLibros());
    } elseif (!preg_match('/^\d{13}$/', $isbn)) {
        // El ISBN tiene que tener 13 números
        http_response_code(400);
        echo json_encode(["error" => "ISBN no válido, debe tener 13 dígitos."]);
    } else {
        // Búsqueda por ISBN
        $libro = $libreria->buscarPorIsbn($isbn);
        if ($libro) {
            echo json_encode($libro);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "No existe ningún libro con ISBN $isbn."]);
        }
    }
} else {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido"]);
}
