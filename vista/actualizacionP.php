<?php if (!isset($this)) { http_response_code(403); exit; } ?>
<?php



if ($contenido) :
    if ($accion) {
        echo "<h1>Pedido actualizado</h1><a href='gestionPedidos.php'>Volver a listado</a>";
    } else {
        echo "<h1>Error al Actualizar</h1>";
    }
else:
    echo "<h1>Error de datos</h1>";
endif;
?>