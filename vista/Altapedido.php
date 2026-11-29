<?php if (!isset($this)) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="includes/styles.css">
    <title>Verificación Usuario</title>
</head>
<body>
    
<?php


if ($contenido) :
?>
    <section class="completo">
    <article class="centrado">
        <h2>Confirmar Pedido</h2>
        <form action="altaP.php" method="post">
            <div class="formulario-conjunto">
                <label for="titulo">Titulo: <?php echo escapar($titulo); ?></label>
                <input type="hidden" id="titulo" name="titulo" value="<?php echo escapar($titulo); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="isbn">Isbn: <?php echo escapar($isbn); ?></label>
                <input type="hidden" id="isbn" name="isbn" value="<?php echo escapar($isbn); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="fecha">fecha: <?php echo escapar($fecha); ?></label>
                <input type="hidden" id="fecha" name="fecha" value="<?php echo escapar($fecha);?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="usuario">Usuario:<?php echo escapar($usuario); ?></label>
                <input type="hidden" id="usuario" name="usuario" value="<?php echo escapar($usuario); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <button type="submit">Confirmar Datos</button>
</div>
                <div class="formulario-conjunto">
                <button type="button" onclick="window.location = 'index.php'">Cancelar Pedido</button>

            </div>
        </form>
    </article>
</section>
<?php
 else:
    echo "<h1>Error en la recepcion </h1>";
 endif;



include 'includes/pie.html';
?>
</body>
</html>