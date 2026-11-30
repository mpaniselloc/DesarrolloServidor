# Servicio REST – Librerías asociadas

Servicio web REST para que las librerías asociadas a LibroSphere puedan **consultar el catálogo de libros** y **buscar un libro por ISBN**.

- **Servidor:** `rest/rest_server.php`
- **Cliente:** `rest/rest_client.php`
- **URL:** `http://localhost/biblioteca/rest/rest_server.php`
- **Formato de respuesta:** JSON
- **Datos:** `modelo/datos/libreria.xml` (se lee con `modelo/libreriaModel.php`)

## Endpoints

| Método | Ruta | Descripción |
| ------ | ---- | ----------- |
| `GET` | `/rest_server.php` | Devuelve todos los libros del catálogo |
| `GET` | `/rest_server.php/{isbn}` | Devuelve el libro con ese ISBN |

Cualquier otro método (`POST`, `PUT`, `DELETE`…) devuelve `405`, porque las librerías asociadas solo pueden consultar. El catálogo lo gestiona el proveedor con el servicio SOAP.

## Datos de cada libro

| Campo | Descripción |
| ----- | ----------- |
| `isbn` | ISBN de 13 dígitos |
| `titulo` | Título |
| `autor` | Autor |
| `categoria` | Categoría |
| `edicion` | Número de edición |
| `promocion` | `si` o `no` (promoción del 30 %) |
| `fecha` | Fecha de publicación (`AAAA-MM-DD`) |
| `portada` | Imagen de la portada (en `includes/img/`) |

## 1. Listar el catálogo

```
GET http://localhost/biblioteca/rest/rest_server.php
```

**Parámetros:** ninguno.

**Respuesta (200):** un array con todos los libros.

```json
[
    {
        "isbn": "9788408184243",
        "titulo": "La sombra del viento",
        "autor": "Carlos Ruiz Zafón",
        "categoria": "Novela",
        "edicion": "3",
        "promocion": "no",
        "fecha": "2001-06-01",
        "portada": "portada_1.png"
    },
    {
        "isbn": "9780307474728",
        "titulo": "Cien años de soledad",
        "autor": "Gabriel García Márquez",
        "categoria": "Clásico",
        "edicion": "5",
        "promocion": "si",
        "fecha": "1967-05-30",
        "portada": "portada_2.png"
    }
]
```

*(En el ejemplo solo se muestran dos libros.)*

## 2. Buscar un libro por ISBN

```
GET http://localhost/biblioteca/rest/rest_server.php/{isbn}
```

**Parámetros:**

| Parámetro | Dónde | Formato | Ejemplo |
| --------- | ----- | ------- | ------- |
| `isbn` | En la ruta | 13 dígitos | `9788408184243` |

**Respuesta (200):** el libro encontrado.

```
GET http://localhost/biblioteca/rest/rest_server.php/9788408184243
```

```json
{
    "isbn": "9788408184243",
    "titulo": "La sombra del viento",
    "autor": "Carlos Ruiz Zafón",
    "categoria": "Novela",
    "edicion": "3",
    "promocion": "no",
    "fecha": "2001-06-01",
    "portada": "portada_1.png"
}
```

## Errores

| Código | Cuándo | Respuesta |
| ------ | ------ | --------- |
| `400` | El ISBN no tiene 13 dígitos | `{"error": "ISBN no válido, debe tener 13 dígitos."}` |
| `404` | No existe ningún libro con ese ISBN | `{"error": "No existe ningún libro con ISBN 9780000000000."}` |
| `405` | Se usa un método que no es `GET` | `{"error": "Método no permitido"}` |

## Acceso desde webs externas y seguridad

- El servidor envía la cabecera `Access-Control-Allow-Origin: *` para que las webs de las librerías asociadas, que están en otros dominios, puedan consultar la API.
- La API es de **solo lectura**: no se puede añadir ni borrar nada desde REST.
- El ISBN se comprueba con una expresión regular antes de buscarlo.
- En el cliente, los datos que llegan se muestran con `escapar()` (`htmlspecialchars`).

## Ejemplo de uso desde PHP

```php
$response = file_get_contents("http://localhost/biblioteca/rest/rest_server.php/9788408184243");
$libro = json_decode($response, true);
echo $libro['titulo'];
```
