<?php if (!isset($this)) { http_response_code(403); exit; } ?>

<section class="completo">
    <article class="centrado">
        <h2>Modificar Pedido</h2>
        <form action="actualizacionP.php" method="post">
            
            <div class="formulario-conjunto">
            <input type="hidden" id="id" name="id" value="<?php echo escapar($user['id']); ?>" required>
                <label for="titulo">Titulo:</label>
                <input type="text" id="titulo" name="titulo" value="<?php echo escapar($user['titulo']); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="isbn">Isbn:</label>
                <input type="text" id="isbn" name="isbn" value="<?php echo escapar($user['isbn']); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="fecha">Fecha:</label>
                <input type="text" id="fecha" name="fecha" value="<?php echo escapar($user['fecha']);?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" readonly name="usuario" value="<?php echo escapar($user['usuario']);?>">
            </div>

            <div class="formulario-conjunto">
                <button type="submit">Confirmar Datos</button>
</div>
       
        </form>
    </article>
</section>
