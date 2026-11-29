<?php if (!isset($this)) { http_response_code(403); exit; } ?>

<section class="completo">
    <article class="centrado">
        <h2>Confirmar Registro</h2>
        <form action="actualizacionC.php" method="post">
            
            <div class="formulario-conjunto">
            <input type="hidden" id="id" name="id" value="<?php echo escapar($user['id']); ?>" required>
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo escapar($user['nombre']); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="edad">Edad:</label>
                <input type="text" id="edad" name="edad" value="<?php echo escapar($user['edad']); ?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="nick">Nick:</label>
                <input type="text" id="nick" name="nick" value="<?php echo escapar($user['nick_usuario']);?>" required>
            </div>

            <div class="formulario-conjunto">
                <label for="contrasena">contrasena:</label>
                <input type="password" id="contrasena" name="contrasena"  required>
            </div>

            <div class="formulario-conjunto">
                <button type="submit">Confirmar Datos</button>
</div>
       
        </form>
    </article>
</section>
