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


if($comprobacion === null):

if ($contenido) :
?>
    <section class="completo">
    <article class="centrado">
        <h2>Confirmar Registro</h2>
        <form action="alta.php" method="post">
            <div class="formulario-conjunto">
                <label for="nombre">Nombre: <?php echo escapar($nombre); ?></label>
                <input type="hidden" id="nombre" name="nombre" value="<?php echo escapar($nombre); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="edad">edad: <?php echo escapar($edad) ." (" . $categoriaEdad . " )"; ?></label>
                <input type="hidden" id="edad" name="edad" value="<?php echo escapar($edad); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="nick">nick: <?php echo escapar($nick); ?></label>
                <input type="hidden" id="nick" name="nick" value="<?php echo escapar($nick);?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="contrasena">contrasena: ********</label>
                <input type="hidden" id="contrasena" name="contrasena" value="<?php echo escapar($contrasena); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <button type="submit">Confirmar Datos</button>
</div>
                <div class="formulario-conjunto">
                <button type="submit" formaction="includes/form.php">Corregir Datos</button>

            </div>
        </form>
    </article>
</section>
<?php
 else:
    echo "<h1>Error en la recepcion </h1>";
 endif;
else:
    ?>
    <section class="completo"> 
    <article class="centrado">
        <h2>El nick ya existe elija otro </h2>
</article>
</section>
<?php
endif;
include 'includes/pie.html';

?>
</body>
</html>