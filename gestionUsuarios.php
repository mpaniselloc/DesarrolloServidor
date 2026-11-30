<?php
require_once __DIR__ . '/controlador/bdControlador.php';
exigirSesion(true);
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

<?php
include_once 'controlador/bdControlador.php';

$listado = new bibliotecaContralador();
$action = isset($_GET['action']) ? $_GET['action'] : null;
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (($action === 'editar' || $action === 'borrar') && (!$id || $id < 1)) {
    echo '<h1>Identificador incorrecto</h1>';
    exit;
}

switch ($action) {
    case 'editar':
        $listado->cargarCliente($id);
        break;  
        case 'borrar':
           if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo '<h1>Solicitud no válida</h1>';
                break;
            }
            if( $listado->eliminarCliente($id)){
                echo "<h1>Cliente Eliminado</h1><a href='gestionUsuarios.php'>Volver a listado</a>";
            } else {
                echo "<h1>Error eliminacion</h1><a href='gestionUsuarios.php'>Volver a listado</a>";
            }
           
            break; 
    default:
    $listado->listadoClientes();
    break;
}

include "includes/pie.html";
endif;
?>

</body>
</html>