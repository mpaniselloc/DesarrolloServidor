<?php
// Cliente SOAP: hace de aplicación del proveedor de LibroSphere para gestionar el catálogo
require_once __DIR__ . '/../includes/funciones.php';

// Datos de conexión con el servidor SOAP (sin WSDL, igual que en el servidor)
// login y password son las credenciales del proveedor que comprueba soap_server.php
$options = [
    'location' => 'http://localhost/biblioteca/soap/soap_server.php',
    'uri' => 'http://localhost/biblioteca/soap/soap_server.php',
    'login' => 'proveedor',
    'password' => 'Proveedor_LS_2026',
];
$client = new SoapClient(null, $options);

// Primero se procesan los formularios (añadir / eliminar) para que el listado ya salga actualizado
$mensaje = null;
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        if ($_POST['action'] === 'create') {
            $mensaje = $client->anadirLibro($_POST['isbn'], $_POST['titulo'], $_POST['autor']);
        } elseif ($_POST['action'] === 'delete') {
            $mensaje = $client->eliminarLibro($_POST['eliminar_isbn']);
        }
    }
    $libros = $client->listarLibros();
} catch (SoapFault $e) {
    // Si el servidor devuelve un error (por ejemplo, credenciales incorrectas) se muestra el mensaje
    $mensaje = "Error SOAP: " . $e->getMessage();
    $libros = [];
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cliente SOAP</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>

<body>
    <header class="header">
        <div class="logo">
            <h1>Proveedor LibroSphere</h1>
        </div>
        <nav class="menu">
            <ul>
                <li><a href="soap_client.php">Catálogo</a></li>
                <li><a href="../index.php">LibroSphere</a></li>
            </ul>
        </nav>
    </header>

    <?php if ($mensaje !== null): ?>
        <h2 style="margin-top:20px;"><?php echo escapar($mensaje); ?></h2>
    <?php endif; ?>

    <!-- Formulario para añadir un libro -->
    <section class="listado">
        <h2>Añadir libro</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="create">
            <div class="formulario-conjunto">
                <label for="isbn">ISBN (13 dígitos):</label>
                <input type="text" name="isbn" id="isbn" required>
            </div>
            <div class="formulario-conjunto">
                <label for="titulo">Título:</label>
                <input type="text" name="titulo" id="titulo" required>
            </div>
            <div class="formulario-conjunto">
                <label for="autor">Autor:</label>
                <input type="text" name="autor" id="autor" required>
            </div>
            <button type="submit">Añadir</button>
        </form>
    </section>

    <!-- Formulario para eliminar un libro -->
    <section class="listado">
        <h2>Eliminar libro</h2>
        <form method="POST" action="" onsubmit="return confirm('¿Estás seguro?')">
            <input type="hidden" name="action" value="delete">
            <div class="formulario-conjunto">
                <label for="eliminar_isbn">ISBN del libro a eliminar:</label>
                <input type="text" name="eliminar_isbn" id="eliminar_isbn" required>
            </div>
            <button type="submit">Eliminar</button>
        </form>
    </section>

    <!-- Listado de libros -->
    <section class="listado">
        <h2>Catálogo (<?php echo count($libros); ?> libros)</h2>
        <div class="listado-header">
            <div class="col">Portada</div>
            <div class="col">ISBN</div>
            <div class="col">Título</div>
            <div class="col">Autor</div>
            <div class="col">Categoría</div>
        </div>
        <?php foreach ($libros as $libro): ?>
            <div class="listado-row">
                <div class="col"><img src="../includes/img/<?php echo escapar($libro['portada']); ?>" width="40"></div>
                <div class="col"><?php echo escapar($libro['isbn']); ?></div>
                <div class="col"><?php echo escapar($libro['titulo']); ?></div>
                <div class="col"><?php echo escapar($libro['autor']); ?></div>
                <div class="col"><?php echo escapar($libro['categoria']); ?></div>
            </div>
        <?php endforeach; ?>
    </section>

    <?php include '../includes/pie.html'; ?>
</body>

</html>