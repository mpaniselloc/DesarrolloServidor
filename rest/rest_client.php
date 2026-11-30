<?php
// Cliente REST: hace de web de una librería asociada que consulta el catálogo de LibroSphere
require_once __DIR__ . '/../includes/funciones.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cliente REST</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>

<body>
    <header class="header">
        <div class="logo">
            <h1>Librería asociada</h1>
        </div>
        <nav class="menu">
            <ul>
                <li><a href="rest_client.php">Catálogo</a></li>
                <li><a href="../index.php">LibroSphere</a></li>
            </ul>
        </nav>
    </header>

    <!-- Formulario para buscar libros -->
    <section class="listado">
        <h2>Catálogo de LibroSphere</h2>
        <form method="GET" action="">
            <label for="isbn">ISBN (opcional):</label>
            <input type="text" name="isbn" id="isbn" placeholder="9788408184243">
            <button type="submit">Buscar</button>
        </form>
        <p>&nbsp;</p>
        <?php
        if (isset($_GET['isbn']) && $_GET['isbn'] !== '') {
            $isbn = $_GET['isbn'];
            $url = "http://localhost/biblioteca/rest/rest_server.php/" . urlencode($isbn);
        } else {
            $isbn = null;
            $url = "http://localhost/biblioteca/rest/rest_server.php";
        }

        // ignore_errors permite leer también la respuesta cuando el servidor devuelve un error (400, 404)
        $options = [
            "http" => [
                "method" => "GET",
                "ignore_errors" => true,
            ],
        ];
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        $datos = json_decode($response, true);

        if ($datos === null) {
            echo "<h3>No se ha podido conectar con el servicio REST.</h3>";
            $libros = [];
        } elseif (isset($datos['error'])) {
            echo "<h3>" . escapar($datos['error']) . "</h3>";
            $libros = [];
        } elseif ($isbn !== null) {
            // Si se busca por ISBN el servidor devuelve un solo libro
            $libros = [$datos];
        } else {
            $libros = $datos;
        }

        foreach ($libros as $libro): ?>
            <div class="contenedor-principal">
                <div class="tarjeta-libro">
                    <div class="imagen-libro"><img src="../includes/img/<?php echo escapar($libro['portada']); ?>"></div>
                    <div class="informacion-libro">
                        <p class="titulo"><?php echo escapar($libro['titulo']); ?></p>
                        <p class="autor"><?php echo escapar($libro['autor']); ?></p>
                        <p class="categoria"><?php echo escapar($libro['categoria']); ?></p>
                        <p class="categoria">ISBN: <?php echo escapar($libro['isbn']); ?></p>
                        <p class="oferta"><?php echo oferta($libro['promocion']); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <?php include '../includes/pie.html'; ?>
</body>

</html>