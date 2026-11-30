<?php if (!isset($this)) { http_response_code(403); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="includes/styles.css">
    <title>Document</title>
</head>
<body>
    

<?php
include "includes/cabecera.html";


if ($contenido) :

if ($accion):
?>
<section class="completo">
    <article class="centrado">
        <h2>Pedido Completado</h2>
        <p>El usuario <?php echo escapar($usuario); ?> ha realizado el pedido de:</p>
        <p><?php echo escapar($titulo); ?></p>
        <p><?php echo escapar($isbn) . " a día ". escapar($fecha); ?></p>
        <a href="index.php">Inicio</a>
</article>
</section>
<?php
 else :
    echo "<h1>Error en la inserción </h1>";
endif;
else :
    echo "<h1>Error en la recepción </h1>";
endif;

include "includes/pie.html";
?>

</body>
</html>