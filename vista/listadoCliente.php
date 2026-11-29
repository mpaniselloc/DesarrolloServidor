<?php if (!isset($this)) { http_response_code(403); exit; } ?>

<h1>Panel de Control de los Usuarios del ERP</h1>

<div class="listado">
<button type="button" class="boton-comprar" onclick="window.location = 'includes/form.php'" style="width:150px;">Nuevo usuario</button>
<p>&nbsp;</p>
<div class="listado-header">

<div class="col">ID</div>
<div class="col">Nombre</div>
<div class="col">Edad</div>
<div class="col">Nick Usuario</div>
<div class="col">Contraseña</div>
<div class="col">Editar</div>
<div class="col">Borrar</div>
</div>
<?php if ($users!== null) : ?>
    <?php foreach ($users as $user):  ?>
    <div class='listado-row'>
        <div class="col"><?php echo escapar($user['id']); ?></div>
        <div class="col"><?php echo escapar($user['nombre']);?></div>
        <div class="col"><?php echo escapar($user['edad']); ?></div> 
        <div class="col"><?php echo escapar($user['nick_usuario']); ?></div>     
        <div class="col"><img src="includes/img/password.svg" alt="Contraseña" title="Contraseña" width="19" height="20" ></div>
        <div class="col">
    <a href="gestionUsuarios.php?action=editar&id=<?php echo escapar($user['id']); ?>"><img src="includes/img/edit.svg" alt="Editar" title="Editar" width="19" height="20" ></a>
    </div>
    <div class="col">
 <form method="post" action="gestionUsuarios.php?action=borrar&id=<?php echo escapar($user['id']); ?>" onsubmit="return confirm('¿Estás seguro?')" style="display:inline;margin:0;">
 <button type="submit" style="background:none;border:0;padding:0;cursor:pointer;"><img src="includes/img/borrar.svg" alt="Borrar" title="Borrar" width="19" height="20" ></button>
 </form>
    </div>
    </div>
    <?php endforeach; ?>
    <?php else : echo "No vale";
    endif;
    ?>
    </div>