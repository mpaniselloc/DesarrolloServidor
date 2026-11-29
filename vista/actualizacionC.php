<?php if (!isset($this)) { http_response_code(403); exit; } ?>
<?php



if ($contenido) :
    if ($accion) {
        echo "<h1>Cliente actualizado</h1><a href='gestionUsuarios.php'>Volver a listado</a>";
    } else {
        echo "<h1>Error al Actualizar</h1>";
    }
else:
    echo "<h1>Error de datos</h1>";
endif;
?>