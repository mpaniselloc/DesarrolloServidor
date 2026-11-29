<?php if (!isset($this)) { http_response_code(403); exit; } ?>
<?php
if (isset($libros)): 
$fecha = date('d/m/y');
?>
<?php foreach ($libros->libro as $libro): ?>
    <form class="contenedor-principal" action="Altapedido.php" method="POST">
        <div class="tarjeta-libro">
            <div class="imagen-libro"><img src="includes/img/<?php echo escapar($libro->portada); ?>"></div>
            <div class="informacion-libro">
                <p class="titulo"><?php echo escapar($libro->titulo); ?></p>
                <p class="autor"><?php echo escapar($libro->autor); ?></p>
                <p class="categoria"><?php echo escapar($libro->categoria); ?></p>
                <p class="oferta"><?php echo oferta($libro->promocion) ?></p>
                <input type="hidden" id="titulo" name="titulo" value="<?php echo escapar($libro->titulo); ?>">
                <input type="hidden" id="isbn" name="isbn" value="<?php echo escapar($libro->isbn); ?>" >
                <input type="hidden" id="fecha" name="fecha" value="<?php echo escapar($fecha); ?>">
                <input type="hidden" id="usuario" name="usuario" value="<?php echo escapar($_SESSION['usuario']); ?>">

                <button type="submit" class="boton-comprar">Comprar</button>
            </div>
            
        </div>
    </form>
<?php endforeach;
else: ?>
    <h1> No hay Libros </h1>

<?php
endif;

?>