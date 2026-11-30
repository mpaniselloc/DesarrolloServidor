<?php
class libreriaModel
{
    private $xmlFile;

    // Permite indicar otro fichero XML (útil para pruebas); por defecto el catálogo real
    public function __construct($xmlFile = null)
    {
        $this->xmlFile = $xmlFile ?? __DIR__ . '/datos/libreria.xml';
    }

    // Usado por la vista de usuario: devuelve el objeto SimpleXML completo
    public function mostrarLibreria()
    {
        if (file_exists($this->xmlFile)) {
            $libreria = simplexml_load_file($this->xmlFile); //convierte el fichero xml en un objeto
            return $libreria;
        } else {
            exit('Error al abrir el archivo XML.');
        }
    }

    // ---- Métodos para los servicios web (NF4) ----

    // Un ISBN válido son 13 dígitos (también se aceptan guiones o espacios, que se eliminan)
    public static function normalizarIsbn($isbn)
    {
        if (!is_string($isbn) && !is_int($isbn)) {
            return null;
        }
        $isbn = preg_replace('/[\s-]/', '', (string)$isbn);
        return preg_match('/^\d{13}$/', $isbn) ? $isbn : null;
    }

    // Convierte un nodo <libro> en un array asociativo (apto para JSON y SOAP)
    private function libroArray($libro)
    {
        return [
            'isbn'      => (string)$libro->isbn,
            'titulo'    => (string)$libro->titulo,
            'autor'     => (string)$libro->autor,
            'categoria' => (string)$libro->categoria,
            'edicion'   => (string)$libro->edicion,
            'promocion' => (string)$libro->promocion,
            'fecha'     => (string)$libro->fecha,
            'portada'   => (string)$libro->portada,
        ];
    }

    // Lectura del XML sin escribir nada
    private function cargarXml()
    {
        $xml = file_exists($this->xmlFile) ? simplexml_load_file($this->xmlFile) : false;
        if ($xml === false) {
            throw new RuntimeException('Error al abrir el catálogo.');
        }
        return $xml;
    }

    // Lista todos los libros como array de arrays
    public function listarLibros()
    {
        $resultado = [];
        foreach ($this->cargarXml()->libro as $libro) {
            $resultado[] = $this->libroArray($libro);
        }
        return $resultado;
    }

    // Devuelve el libro con ese ISBN o null si no existe
    public function buscarPorIsbn($isbn)
    {
        $isbn = self::normalizarIsbn($isbn);
        if ($isbn === null) {
            return null;
        }
        foreach ($this->cargarXml()->libro as $libro) {
            if ((string)$libro->isbn === $isbn) {
                return $this->libroArray($libro);
            }
        }
        return null;
    }

    // Añade un libro nuevo. La portada siempre es portada_1.png (portada de prueba)
    public function anadirLibro($isbn, $titulo, $autor)
    {
        $isbn = self::normalizarIsbn($isbn);
        $titulo = is_string($titulo) ? trim($titulo) : '';
        $autor = is_string($autor) ? trim($autor) : '';
        if ($isbn === null) {
            return ['ok' => false, 'mensaje' => 'ISBN no válido: debe tener 13 dígitos.'];
        }
        if ($titulo === '' || $autor === '') {
            return ['ok' => false, 'mensaje' => 'El título y el autor son obligatorios.'];
        }

        return $this->modificarXml(function ($xml) use ($isbn, $titulo, $autor) {
            foreach ($xml->libro as $libro) {
                if ((string)$libro->isbn === $isbn) {
                    return ['ok' => false, 'mensaje' => "Ya existe un libro con ISBN $isbn."];
                }
            }
            $nuevo = $xml->addChild('libro');
            // Mismos campos que el resto de libros; los que no da el proveedor llevan un valor por defecto
            $campos = [
                'titulo'    => $titulo,
                'autor'     => $autor,
                'categoria' => 'Sin categoría',
                'isbn'      => $isbn,
                'edicion'   => '1',
                'promocion' => 'no',
                'fecha'     => date('Y-m-d'),
                'portada'   => 'portada_1.png',
            ];
            foreach ($campos as $campo => $valor) {
                // addChild no escapa caracteres especiales (&, <...), así que se escapan antes
                $nuevo->addChild($campo, htmlspecialchars($valor, ENT_XML1, 'UTF-8'));
            }
            return ['ok' => true, 'mensaje' => 'Libro añadido correctamente.'];
        });
    }

    // Elimina el libro con ese ISBN
    public function eliminarLibro($isbn)
    {
        $isbn = self::normalizarIsbn($isbn);
        if ($isbn === null) {
            return ['ok' => false, 'mensaje' => 'ISBN no válido: debe tener 13 dígitos.'];
        }

        return $this->modificarXml(function ($xml) use ($isbn) {
            $indice = 0;
            foreach ($xml->libro as $libro) {
                if ((string)$libro->isbn === $isbn) {
                    unset($xml->libro[$indice]);
                    return ['ok' => true, 'mensaje' => 'Libro eliminado correctamente.'];
                }
                $indice++;
            }
            return ['ok' => false, 'mensaje' => "No existe ningún libro con ISBN $isbn."];
        });
    }

    // Abre el XML con bloqueo exclusivo, aplica el cambio y lo guarda.
    // El bloqueo evita que dos peticiones a la vez se pisen y se pierdan datos.
    private function modificarXml(callable $cambio)
    {
        $fichero = fopen($this->xmlFile, 'c+');
        if ($fichero === false || !flock($fichero, LOCK_EX)) {
            return ['ok' => false, 'mensaje' => 'No se pudo acceder al catálogo.'];
        }
        try {
            $xml = simplexml_load_string(stream_get_contents($fichero));
            if ($xml === false) {
                return ['ok' => false, 'mensaje' => 'El catálogo está dañado.'];
            }
            $resultado = $cambio($xml);
            if ($resultado['ok']) {
                // Se reformatea para que el XML quede indentado y legible
                $dom = new DOMDocument('1.0', 'UTF-8');
                $dom->preserveWhiteSpace = false;
                $dom->formatOutput = true;
                $dom->loadXML($xml->asXML());
                ftruncate($fichero, 0);
                rewind($fichero);
                fwrite($fichero, $dom->saveXML());
                fflush($fichero);
            }
            return $resultado;
        } finally {
            flock($fichero, LOCK_UN);
            fclose($fichero);
        }
    }
}
