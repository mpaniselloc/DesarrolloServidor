<?php
class libreriaModel
{
    private $xmlFile = __DIR__ . '/datos/libreria.xml';

    public function mostrarLibreria()
    {
        if (file_exists($this->xmlFile)) {
            $libreria = simplexml_load_file($this->xmlFile); //convierte el fichero xml en un objeto
            return $libreria;
        } else {
            exit('Error al abrir el archivo XML.');
        }
    }

    // Métodos para los servicios REST y SOAP (NF4)

    // Lista todos los libros como un array (para poder enviarlos en JSON o por SOAP)
    public function listarLibros()
    {
        $xml = simplexml_load_file($this->xmlFile);
        $result = [];
        foreach ($xml->libro as $libro) {
            $result[] = [
                'isbn' => (string) $libro->isbn,
                'titulo' => (string) $libro->titulo,
                'autor' => (string) $libro->autor,
                'categoria' => (string) $libro->categoria,
                'edicion' => (string) $libro->edicion,
                'promocion' => (string) $libro->promocion,
                'fecha' => (string) $libro->fecha,
                'portada' => (string) $libro->portada,
            ];
        }
        return $result;
    }

    // Busca un libro por su ISBN, devuelve null si no existe
    public function buscarPorIsbn($isbn)
    {
        foreach ($this->listarLibros() as $libro) {
            if ($libro['isbn'] === $isbn) {
                return $libro;
            }
        }
        return null;
    }

    // Añade un libro nuevo, siempre con la portada de prueba portada_1.png
    public function anadirLibro($isbn, $titulo, $autor)
    {
        if (!preg_match('/^\d{13}$/', $isbn)) {
            return "ISBN no válido, debe tener 13 dígitos.";
        }
        if (trim($titulo) === '' || trim($autor) === '') {
            return "El título y el autor son obligatorios.";
        }
        if ($this->buscarPorIsbn($isbn) !== null) {
            return "Ya existe un libro con ISBN $isbn.";
        }

        $xml = simplexml_load_file($this->xmlFile);
        $nuevoLibro = $xml->addChild('libro');
        // htmlspecialchars para que caracteres como & no rompan el XML
        $nuevoLibro->addChild('titulo', htmlspecialchars($titulo));
        $nuevoLibro->addChild('autor', htmlspecialchars($autor));
        $nuevoLibro->addChild('categoria', 'Sin categoría');
        $nuevoLibro->addChild('isbn', $isbn);
        $nuevoLibro->addChild('edicion', '1');
        $nuevoLibro->addChild('promocion', 'no');
        $nuevoLibro->addChild('fecha', date('Y-m-d'));
        $nuevoLibro->addChild('portada', 'portada_1.png');
        $xml->asXML($this->xmlFile);
        return "Libro añadido correctamente.";
    }

    // Elimina el libro con ese ISBN
    public function eliminarLibro($isbn)
    {
        $xml = simplexml_load_file($this->xmlFile);
        $index = 0;
        foreach ($xml->libro as $libro) {
            if ((string) $libro->isbn === $isbn) {
                unset($xml->libro[$index]);
                $xml->asXML($this->xmlFile);
                return "Libro eliminado correctamente.";
            }
            $index++;
        }
        return "No existe ningún libro con ISBN $isbn.";
    }
}
