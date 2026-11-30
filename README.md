# 📚 LibroSphere – Sistema de Gestión de Biblioteca

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-XAMPP-D22128?logo=apache&logoColor=white)
![Arquitectura](https://img.shields.io/badge/Arquitectura-MVC-2ea44f)
![Servicios web](https://img.shields.io/badge/Servicios%20web-REST%20%7C%20SOAP-orange)

Aplicación web desarrollada en **PHP** con el patrón **MVC (Modelo-Vista-Controlador)** y **Programación Orientada a Objetos**. Gestiona una librería online, LibroSphere, con:

- inicio de sesión por roles;
- registro de usuarios;
- catálogo de libros en **XML** y compra de libros;
- un panel de administración (ERP) para gestionar clientes y pedidos guardados en **MySQL**;
- dos **servicios web**:
  - una **API REST** para las librerías asociadas;
  - un **servicio SOAP** para que el proveedor gestione el catálogo.

---

## 📑 Índice

1. [Funcionalidades](#-funcionalidades)
2. [Arquitectura](#-arquitectura)
3. [Estructura del proyecto](#-estructura-del-proyecto)
4. [Requisitos](#-requisitos)
5. [Instalación](#-instalación)
6. [Credenciales de prueba](#-credenciales-de-prueba)
7. [Servicios web (NF4)](#-servicios-web-nf4)
8. [Seguridad](#-seguridad)
9. [Evolución del proyecto](#-evolución-del-proyecto)
10. [Autor](#-autor)

---

## 🚀 Funcionalidades

### Usuarios y sesiones
- **Inicio de sesión contra la base de datos:**
  - los usuarios están en la tabla `usuarios`;
  - las contraseñas se guardan cifradas en **SHA-256**;
  - se comparan con `hash_equals()`.
- **Roles:**
  - **Administrador (`admin`):** accede al panel ERP con los módulos de gestión.
  - **Usuario estándar:** accede al catálogo y puede comprar libros.
- **Control de sesión:**
  - la sesión caduca tras **30 minutos de inactividad**;
  - se regenera el identificador al iniciar sesión (`session_regenerate_id`);
  - las páginas protegidas redirigen al inicio si no hay sesión o el rol no es el adecuado.
- **Registro de usuarios:**
  - formulario de alta con una pantalla de confirmación para corregir los datos;
  - control de nick repetido;
  - clasificación por edad (*Joven* / *Senior*).

### Catálogo y compras
- **Catálogo de libros** leído de `modelo/datos/libreria.xml` con **SimpleXML**. De cada libro se guarda: título, autor, categoría, ISBN, edición, promoción, fecha y portada.
- **Promociones:** los libros en promoción muestran el aviso *"Promoción del 30%"*.
- **Compra:** el botón *Comprar* de cada libro lleva a una pantalla de confirmación y registra el pedido en la tabla `pedidos`, siempre a nombre del usuario de la sesión.

### Panel de administración (ERP)
- **Gestión de clientes:** listado, edición (nombre, edad, nick y contraseña) y eliminación de usuarios.
- **Gestión de pedidos:** listado, edición y eliminación de pedidos.
- **Gestión de libros:** el catálogo lo gestiona el proveedor mediante el servicio SOAP.

### Servicios web
- **REST** (`rest/`): las librerías asociadas consultan el catálogo y buscan libros por ISBN. Responde en JSON.
- **SOAP** (`soap/`): el proveedor lista, añade y elimina libros del catálogo con acceso autenticado. Los libros nuevos se guardan con la portada `portada_1.png`.

---

## 🏗️ Arquitectura

El proyecto sigue el patrón **MVC**:
- los ficheros de la raíz solo hacen de punto de entrada y llaman al controlador;
- el controlador pide los datos al modelo y carga la vista correspondiente;
- los servicios REST y SOAP reutilizan el mismo modelo que la web.

```mermaid
flowchart LR
    N[Navegador] --> E[Puntos de entrada<br/>index.php, alta.php, gestion*.php...]
    E --> C[Controladores<br/>bdControlador / libreriaControlador]
    C --> V[Vistas<br/>vista/*.php]
    C --> MB[Modelo BD<br/>modelo/bd/mysql.php]
    C --> ML[Modelo libros<br/>modelo/libreriaModel.php]
    MB --> DB[(MySQL<br/>usuarios, pedidos)]
    ML --> XML[(libreria.xml)]

    LA[Librerías asociadas] -- HTTP GET / JSON --> RS[rest/rest_server.php]
    PR[Proveedor] -- SOAP / XML --> SS[soap/soap_server.php]
    RS --> ML
    SS --> ML
```

| Capa | Ficheros | Responsabilidad |
| ---- | -------- | --------------- |
| **Modelo** | `modelo/bd/mysql.php` | Clase `bibliotecaBD`: conexión única con **mysqli** y consultas preparadas sobre `usuarios` y `pedidos` |
| | `modelo/libreriaModel.php` | Clase `libreriaModel`: lectura y modificación del catálogo XML |
| **Controlador** | `controlador/bdControlador.php` | Login, registro, compras y gestión de clientes y pedidos |
| | `controlador/libreriaControlador.php` | Listado del catálogo para los usuarios |
| **Vista** | `vista/*.php` | Pantallas en HTML. No se pueden abrir directamente (devuelven 403) |
| **Servicios** | `rest/`, `soap/` | Servidores y clientes de los servicios web |

---

## 📁 Estructura del proyecto

```text
biblioteca/
├── index.php                     # Entrada: login, panel admin o catálogo según el rol
├── gestionUsuarios.php           # Gestión de clientes (solo admin)
├── gestionPedidos.php            # Gestión de pedidos (solo admin)
├── Altaformulario.php            # Confirmación de los datos de registro
├── alta.php                      # Alta del nuevo usuario
├── Altapedido.php                # Confirmación de la compra
├── altaP.php                     # Alta del pedido
├── actualizacionC.php            # Guarda los cambios de un cliente
├── actualizacionP.php            # Guarda los cambios de un pedido
├── config.ini                    # Conexión a la BD y credenciales del proveedor SOAP
├── .htaccess                     # Impide descargar config.ini desde el navegador
│
├── controlador/
│   ├── bdControlador.php         # Controlador principal (usuarios, pedidos, sesión)
│   └── libreriaControlador.php   # Controlador del catálogo
│
├── modelo/
│   ├── bd/mysql.php              # Acceso a MySQL (consultas preparadas)
│   ├── libreriaModel.php         # Acceso al catálogo XML
│   └── datos/libreria.xml        # Catálogo de libros
│
├── vista/
│   ├── adminVista.php            # Panel ERP
│   ├── userVista.php             # Catálogo de libros
│   ├── listadoCliente.php        # Tabla de clientes
│   ├── listadoPedidos.php        # Tabla de pedidos
│   ├── actualizacionCliente.php  # Formulario de edición de cliente
│   ├── actualizacionPedidos.php  # Formulario de edición de pedido
│   ├── form.php                  # Formulario de registro
│   └── ...                       # Pantallas de confirmación y resultado
│
├── rest/
│   ├── rest_server.php           # API REST (JSON)
│   ├── rest_client.php           # Cliente de una librería asociada
│   └── README.md                 # Documentación de los endpoints
│
├── soap/
│   ├── soap_server.php           # Servicio SOAP (clase LibreriaService)
│   ├── soap_client.php           # Cliente del proveedor
│   └── README.md                 # Documentación de los métodos
│
├── sesiones/controlSesiones/
│   ├── validarSesion.php         # Valida el login e inicia la sesión
│   └── cerrarSesion.php          # Cierra la sesión
│
└── includes/
    ├── cabecera.html, pie.html   # Cabecera y pie comunes
    ├── login.php                 # Formulario de acceso
    ├── form.php                  # Entrada al formulario de registro
    ├── funciones.php             # Validaciones, escapado y control de sesión
    ├── styles.css                # Estilos
    └── img/                      # Portadas de los libros e iconos
```

---

## 🛠️ Requisitos

| Componente | Versión / detalle |
| ---------- | ----------------- |
| Servidor web | Apache (XAMPP, WAMP o LAMP) |
| PHP | 8.0 o superior |
| Extensiones PHP | `mysqli`, `SimpleXML` y **`soap`** (para el servicio SOAP) |
| Base de datos | MySQL o MariaDB |
| Navegador | Chrome, Firefox, Edge o Safari |

---

## ⚙️ Instalación

### 1. Copiar el proyecto
Copia el proyecto en una carpeta llamada **`biblioteca`** dentro del directorio del servidor:

- **XAMPP (Windows):** `C:\xampp\htdocs\biblioteca`
- **Linux:** `/opt/lampp/htdocs/biblioteca` o `/var/www/html/biblioteca`

> Los clientes REST y SOAP llaman a `http://localhost/biblioteca/...`. Si usas otra carpeta, cambia las URL de `rest/rest_client.php` y `soap/soap_client.php`.

### 2. Activar la extensión SOAP
En `C:\xampp\php\php.ini`, quita el `;` de esta línea:

```ini
extension=soap
```

### 3. Iniciar Apache y MySQL
Arráncalos desde el **XAMPP Control Panel**. Si ya estaban arrancados, reinicia Apache para que cargue el cambio del paso 2.

### 4. Crear la base de datos
Ejecuta este script en phpMyAdmin (`http://localhost/phpmyadmin`):

```sql
CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE biblioteca;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  edad INT NOT NULL,
  nick_usuario VARCHAR(50) NOT NULL UNIQUE,
  contrasena CHAR(64) NOT NULL          -- SHA-256 en hexadecimal
);

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(255) NOT NULL,
  isbn VARCHAR(20) NOT NULL,
  fecha VARCHAR(20) NOT NULL,
  usuario VARCHAR(50) NOT NULL
);

INSERT INTO usuarios (nombre, edad, nick_usuario, contrasena) VALUES
  ('Administrador', 30, 'admin', SHA2('abcdef', 256)),
  ('Usuario',       25, 'user',  SHA2('123456', 256));
```

### 5. Revisar `config.ini`

```ini
server = localhost
user = root
pasw =
bd = biblioteca

; Acceso del proveedor al servicio SOAP (la clave se guarda en sha256)
soap_usuario = proveedor
soap_clave = <hash sha256 de la clave>
```

Cambia `user` y `pasw` si tu MySQL tiene otro usuario o contraseña.

### 6. Abrir la aplicación

| Página | URL |
| ------ | --- |
| Web de LibroSphere | `http://localhost/biblioteca/` |
| Cliente REST | `http://localhost/biblioteca/rest/rest_client.php` |
| Cliente SOAP | `http://localhost/biblioteca/soap/soap_client.php` |

---

## 🔑 Credenciales de prueba

| Rol | Usuario | Contraseña | Acceso |
| --- | ------- | ---------- | ------ |
| **Administrador** | `admin` | `abcdef` | Panel ERP |
| **Usuario** | `user` | `123456` | Catálogo de libros |
| **Proveedor (SOAP)** | `proveedor` | definida en `soap/soap_client.php` | Servicio SOAP |

También se pueden crear usuarios nuevos desde el enlace **Nuevo Registro** de la pantalla de acceso.

---

## 🌐 Servicios web (NF4)

Los dos servicios trabajan sobre el mismo catálogo (`modelo/datos/libreria.xml`) a través de `libreriaModel`. Así, lo que añade o elimina el proveedor por SOAP se ve al momento en la API REST y en la web.

### API REST – Librerías asociadas
Consulta del catálogo en **JSON**, de solo lectura. 📄 Documentación completa: [`rest/README.md`](rest/README.md)

| Método | Ruta | Descripción |
| ------ | ---- | ----------- |
| `GET` | `/rest/rest_server.php` | Catálogo completo |
| `GET` | `/rest/rest_server.php/{isbn}` | Libro por ISBN |

```bash
curl http://localhost/biblioteca/rest/rest_server.php/9788408184243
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

Códigos de respuesta:

| Código | Cuándo |
| ------ | ------ |
| `200` | Correcto |
| `400` | ISBN no válido |
| `404` | El ISBN no existe |
| `405` | Método distinto de `GET` |

### Servicio SOAP – Proveedor
Gestión del catálogo **sin WSDL** y con **autenticación del proveedor**. 📄 Documentación completa: [`soap/README.md`](soap/README.md)

| Método | Parámetros | Respuesta |
| ------ | ---------- | --------- |
| `listarLibros()` | — | Array con todos los libros |
| `anadirLibro($isbn, $titulo, $autor)` | ISBN (13 dígitos), título, autor | Mensaje con el resultado |
| `eliminarLibro($isbn)` | ISBN | Mensaje con el resultado |

```php
$client = new SoapClient(null, [
    'location' => 'http://localhost/biblioteca/soap/soap_server.php',
    'uri'      => 'http://localhost/biblioteca/soap/soap_server.php',
    'login'    => 'proveedor',
    'password' => '(clave del proveedor)',
]);

echo $client->anadirLibro('9781111111111', 'Libro de prueba', 'Autor de prueba');
// Libro añadido correctamente.
```

Todos los libros añadidos por SOAP se guardan automáticamente con la portada de prueba **`portada_1.png`**.

---

## 🔒 Seguridad

| Medida | Dónde |
| ------ | ----- |
| Contraseñas cifradas en **SHA-256** y comparadas con `hash_equals()` | Login de usuarios y credenciales del proveedor SOAP |
| **Consultas preparadas** (`prepare` / `bind_param`) contra inyección SQL | `modelo/bd/mysql.php` |
| Escapado de toda la salida con `htmlspecialchars` (función `escapar()`) contra XSS | Vistas y clientes |
| Validación de los datos recibidos (`filter_input`, `filter_var`, expresiones regulares) | Controladores, modelo y servicios |
| Control de sesión, roles y caducidad por inactividad | `includes/funciones.php` |
| Borrados solo por `POST` y con confirmación | Gestión de clientes y pedidos |
| Vistas inaccesibles directamente (403) | `vista/*.php` |
| `config.ini` protegido con `.htaccess` | Raíz del proyecto |
| API REST de solo lectura y servicio SOAP con usuario y clave | `rest/`, `soap/` |

---

## 🗺️ Evolución del proyecto

| Unidad | Contenido |
| ------ | --------- |
| **NF1** | Web en PHP: login, catálogo de libros en XML, formularios y funciones |
| **NF2** | Reestructuración con **MVC** y **POO** |
| **NF3** | Base de datos **MySQL**: usuarios, pedidos, panel ERP y sesiones |
| **NF4** | **Servicios web**: API REST para librerías asociadas y servicio SOAP para el proveedor |

---

## 👤 Autor

- **Proyecto:** LibroSphere – Aplicación web de gestión de biblioteca
- **Módulo:** Desarrollo Web en Entorno Servidor (DWES)
- **Autor:** Marc Panisello Chiva
