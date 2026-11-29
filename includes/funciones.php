<?php
function comprobarVariables(){
    if (isset($_POST['nombre'], $_POST['edad'], $_POST['nick'], $_POST['contrasena']) && is_string($_POST['nombre']) && is_string($_POST['edad']) && is_string($_POST['nick']) && is_string($_POST['contrasena']) && trim($_POST['nombre']) !== '' && trim($_POST['nick']) !== '' && $_POST['contrasena'] !== '' && filter_var($_POST['edad'], FILTER_VALIDATE_INT) !== false){
        $nombre = $_POST['nombre'];
        $edad = $_POST['edad'];
        $nick = $_POST['nick'];
        $contrasena = $_POST['contrasena'];
    $contenido = true;
 return [$nombre,$edad,$nick,$contrasena,$contenido];
} else {
    $contenido = false;
    return [null,null,null,null,false];
}
}
function comprobarVariablesP(){
    if (isset($_POST['titulo'], $_POST['isbn'], $_POST['fecha'], $_POST['usuario']) && is_string($_POST['titulo']) && is_string($_POST['isbn']) && is_string($_POST['fecha']) && is_string($_POST['usuario'])){
        $titulo = $_POST['titulo'];
        $isbn = $_POST['isbn'];
        $fecha = $_POST['fecha'];
        $usuario = $_POST['usuario'];
    $contenido = true;
 return [$usuario,$titulo,$fecha,$isbn,$contenido];
} else {
    $contenido = false;
    return [null,null,null,null,false];
}

}
function categoriaEdad($a){
    $b="";
    if ($a >= 15 && $a <= 20){
        $b = "Joven";
    } elseif ($a > 60) {
        $b = "Senior";
    } else {
        $b ="";
    }
return $b;

    }

function imagenEdad($a){
$b="";
if ($a >= 15 && $a <= 20){
    $b = "&#128512;";
}
return $b;
}
function oferta($a){
    if ($a=="si"){
     $b= "Promocion del 30%";
     return $b;
    }
}
function escapar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
function sesionActiva() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['usuario'], $_SESSION['tiempo'], $_SESSION['tiempo_inicio']) || time() - $_SESSION['tiempo_inicio'] > 1800) {
        session_unset();
        return false;
    }
    $_SESSION['tiempo_inicio'] = time();
    return true;
}
function exigirSesion($admin) {
    if (!sesionActiva() || ($admin && $_SESSION['usuario'] !== 'admin')) {
        header('Location: index.php');
        exit;
    }
}

