# Servicio SOAP – Gestión del catálogo por el proveedor

Servicio web SOAP para que el proveedor de LibroSphere pueda **listar**, **añadir** y **eliminar** libros del catálogo.

- **Servidor:** `soap/soap_server.php` (clase `LibreriaService`)
- **Cliente:** `soap/soap_client.php`
- **URL (location):** `http://localhost/biblioteca/soap/soap_server.php`
- **Identificador del servicio (uri):** `http://localhost/biblioteca/soap/soap_server.php`
- **Modo:** sin WSDL (`new SoapServer(null, ...)` / `new SoapClient(null, ...)`)
- **Datos:** `modelo/datos/libreria.xml` (se modifica con `modelo/libreriaModel.php`)
- **Requisito:** extensión `soap` activada en el `php.ini` (`extension=soap`)

## Conexión desde un cliente

Al trabajar sin WSDL, el cliente tiene que indicar `location` y `uri`. El `uri` debe ser **el mismo** que el del servidor. Además, hay que enviar el usuario y la clave del proveedor:

```php
$options = [
    'location' => 'http://localhost/biblioteca/soap/soap_server.php',
    'uri' => 'http://localhost/biblioteca/soap/soap_server.php',
    'login' => 'proveedor',
    'password' => '(clave del proveedor)',
];
$client = new SoapClient(null, $options);
```

## Métodos

| Método | Parámetros de entrada | Respuesta |
| ------ | --------------------- | --------- |
| `listarLibros()` | Ninguno | Array con todos los libros |
| `anadirLibro($isbn, $titulo, $autor)` | ISBN, título y autor | Mensaje de texto con el resultado |
| `eliminarLibro($isbn)` | ISBN | Mensaje de texto con el resultado |

### 1. `listarLibros()`

Devuelve todos los libros del catálogo.

**Parámetros:** ninguno.

**Respuesta:** un array de libros. Cada libro es un array asociativo con estos campos:

| Campo | Tipo | Descripción |
| ----- | ---- | ----------- |
| `isbn` | string | ISBN de 13 dígitos |
| `titulo` | string | Título |
| `autor` | string | Autor |
| `categoria` | string | Categoría |
| `edicion` | string | Número de edición |
| `promocion` | string | `si` o `no` |
| `fecha` | string | Fecha (`AAAA-MM-DD`) |
| `portada` | string | Imagen de la portada (en `includes/img/`) |

**Ejemplo:**

```php
$libros = $client->listarLibros();
echo $libros[0]['titulo']; // La sombra del viento
```

```php
[
    [
        'isbn' => '9788408184243',
        'titulo' => 'La sombra del viento',
        'autor' => 'Carlos Ruiz Zafón',
        'categoria' => 'Novela',
        'edicion' => '3',
        'promocion' => 'no',
        'fecha' => '2001-06-01',
        'portada' => 'portada_1.png',
    ],
    // ... resto de libros
]
```

### 2. `anadirLibro($isbn, $titulo, $autor)`

Añade un libro nuevo al catálogo.

**Parámetros:**

| Parámetro | Tipo | Obligatorio | Descripción |
| --------- | ---- | ----------- | ----------- |
| `$isbn` | string | Sí | 13 dígitos, no puede existir ya en el catálogo |
| `$titulo` | string | Sí | No puede estar vacío |
| `$autor` | string | Sí | No puede estar vacío |

El resto de campos se rellenan automáticamente:

| Campo | Valor |
| ----- | ----- |
| `portada` | **`portada_1.png`** (portada de prueba para todos los libros nuevos) |
| `categoria` | `Sin categoría` |
| `edicion` | `1` |
| `promocion` | `no` |
| `fecha` | Fecha del día en que se añade |

**Respuestas posibles:**

| Caso | Mensaje |
| ---- | ------- |
| Correcto | `Libro añadido correctamente.` |
| ISBN que no tiene 13 dígitos | `ISBN no válido, debe tener 13 dígitos.` |
| Título o autor vacío | `El título y el autor son obligatorios.` |
| El ISBN ya existe | `Ya existe un libro con ISBN 9781111111111.` |

**Ejemplo:**

```php
echo $client->anadirLibro('9781111111111', 'Libro de prueba', 'Autor de prueba');
// Libro añadido correctamente.
```

### 3. `eliminarLibro($isbn)`

Elimina del catálogo el libro con ese ISBN.

**Parámetros:**

| Parámetro | Tipo | Obligatorio | Descripción |
| --------- | ---- | ----------- | ----------- |
| `$isbn` | string | Sí | ISBN del libro que se quiere eliminar |

**Respuestas posibles:**

| Caso | Mensaje |
| ---- | ------- |
| Correcto | `Libro eliminado correctamente.` |
| El ISBN no existe | `No existe ningún libro con ISBN 9781111111111.` |

**Ejemplo:**

```php
echo $client->eliminarLibro('9781111111111');
// Libro eliminado correctamente.
```

## Seguridad

- **Solo el proveedor puede usar el servicio.** El cliente envía usuario y clave con las opciones `login` y `password` del `SoapClient` (autenticación básica HTTP). El servidor los recibe en `$_SERVER['PHP_AUTH_USER']` y `$_SERVER['PHP_AUTH_PW']` y los comprueba **antes** de llamar a `handle()`.
- **Las credenciales están en `config.ini`** (`soap_usuario` y `soap_clave`), que no se puede descargar desde el navegador gracias al `.htaccess`. La clave no está en texto plano, sino su hash **sha256**, igual que las contraseñas de los usuarios. Se compara con `hash_equals`.
- **Validación de datos** en el modelo: ISBN de 13 dígitos, título y autor obligatorios y sin ISBN duplicados, para que el catálogo no quede con datos incorrectos.
- En el cliente, todo lo que se muestra pasa por `escapar()` (`htmlspecialchars`).
- La autenticación básica envía la clave codificada en base64, no cifrada. En un servidor real habría que usar **HTTPS**.

## Errores (SoapFault)

Si el usuario o la clave no son correctos, el servidor no ejecuta ningún método y devuelve un error SOAP con `$server->fault()`. En el cliente llega como una excepción `SoapFault`:

```php
try {
    $libros = $client->listarLibros();
} catch (SoapFault $e) {
    echo "Error SOAP: " . $e->getMessage();
    // Error SOAP: Acceso no autorizado: usuario o clave del proveedor incorrectos.
}
```

## Ejemplo de mensaje SOAP

Petición que envía el cliente al llamar a `eliminarLibro('9781111111111')`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:ns1="http://localhost/biblioteca/soap/soap_server.php"
    xmlns:xsd="http://www.w3.org/2001/XMLSchema"
    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
    xmlns:SOAP-ENC="http://schemas.xmlsoap.org/soap/encoding/"
    SOAP-ENV:encodingStyle="http://schemas.xmlsoap.org/soap/encoding/">
    <SOAP-ENV:Body>
        <ns1:eliminarLibro>
            <param0 xsi:type="xsd:string">9781111111111</param0>
        </ns1:eliminarLibro>
    </SOAP-ENV:Body>
</SOAP-ENV:Envelope>
```

Respuesta del servidor:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/"
    xmlns:ns1="http://localhost/biblioteca/soap/soap_server.php"
    xmlns:xsd="http://www.w3.org/2001/XMLSchema"
    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
    xmlns:SOAP-ENC="http://schemas.xmlsoap.org/soap/encoding/"
    SOAP-ENV:encodingStyle="http://schemas.xmlsoap.org/soap/encoding/">
    <SOAP-ENV:Body>
        <ns1:eliminarLibroResponse>
            <return xsi:type="xsd:string">Libro eliminado correctamente.</return>
        </ns1:eliminarLibroResponse>
    </SOAP-ENV:Body>
</SOAP-ENV:Envelope>
```
