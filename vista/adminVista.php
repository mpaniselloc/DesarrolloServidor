<?php if (!isset($this)) { http_response_code(403); exit; } ?>
<div class="contenedor-modulos">
    <div class="modulo">
        <div class="icono icono-clientes"></div>
        <p><a href="gestionUsuarios.php">Gestión Clientes</a></p>
    </div>
    <div class="modulo">
        <div class="icono icono-libros"></div>
        <p>Gestión Libros</p>
    </div>
    <div class="modulo">
        <div class="icono icono-pedidos"></div>
        <a href="gestionPedidos.php"><p>Gestión Pedidos</p></a>
    </div>
</div>