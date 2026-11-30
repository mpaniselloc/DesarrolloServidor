<?php
require_once __DIR__ . '/controlador/bdControlador.php';
$activa = sesionActiva();
$controladorBD = new bibliotecaContralador();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>libreria</title>
    <link rel="stylesheet" href="includes/styles.css">
</head>
<body>

<?php
//Index sin  logear
if (!isset($_SESSION['usuario'])):
include 'includes/cabecera.html';
?>
<?php
$controladorBD->cargarLogin();
?>

<?php
include 'includes/pie.html';
//Index si se ha logeado
else:
    include 'includes/cabecera.html';
    

?>
<div>
 Usuario: "<?php echo escapar($_SESSION['usuario']);?>"&nbsp;&nbsp;&nbsp;&nbsp;Sesion iniciada a las <?php echo date("d/m/Y G:i:s",$_SESSION['tiempo']);?>&nbsp;&nbsp;&nbsp;&nbsp;<a href="sesiones/controlSesiones/cerrarSesion.php" class="enlace_sesion">Cerrar sesión</a>
</div>
 <section class="listado">

			<?php
            include_once 'controlador/libreriaControlador.php';
            if ($_SESSION['usuario']=="admin"){
                $controladorBD->cargarAdmin();//admin

            } else {
                $controlador = new libreriaControlador();
                $controlador->listadoLibros();//user
            }
            ?>
</section>

			
<?php
include "includes/pie.html";
endif;
?>
</body>
</html>