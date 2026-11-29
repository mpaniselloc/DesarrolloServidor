<?php
require_once __DIR__ . '/../modelo/bd/mysql.php';
require_once __DIR__ . '/../includes/funciones.php';
class bibliotecaContralador{
    public function listadoClientes(){
        $users = bibliotecaBD::listadoClientes();
        include __DIR__ . '/../vista/listadoCliente.php';
    }
    public function cargarCliente($id){
        $users = bibliotecaBD::cargarCliente($id);
        if (!$users) {
            echo '<h1>Registro no encontrado</h1>';
            return;
        }
        $user = $users[0];
        include __DIR__ . '/../vista/actualizacionCliente.php';
    }
    public function actualizarCliente($id,$nombre,$edad,$nick,$contrasena){
        $actualizacion= bibliotecaBD::actualizarCliente($id,$nombre,$edad,$nick,$contrasena);
        return $actualizacion;
    }
    public function eliminarCliente($id){
        $eliminacion= bibliotecaBD::eliminarCliente($id);
        return $eliminacion;
    }
    //Metodos para los Pedidos
    public function listadoPedidos(){
        $users = bibliotecaBD::listadoPedidos();
        include __DIR__ . '/../vista/listadoPedidos.php';
    }
    public function cargarPedido($id){
        $users = bibliotecaBD::cargarPedido($id);
        if (!$users) {
            echo '<h1>Registro no encontrado</h1>';
            return;
        }
        $user = $users[0];
        include __DIR__ . '/../vista/actualizacionPedidos.php';
    }
    public function actualizarPedido($id,$titulo,$isbn,$fecha,$usuario){
        $actualizacion= bibliotecaBD::actualizarPedido($id,$titulo,$isbn,$fecha,$usuario);
        return $actualizacion;
    }
    public function eliminarPedido($id){
        $eliminacion= bibliotecaBD::eliminarPedido($id);
        return $eliminacion;
    }

    public function confirmarCliente() {
        list($nombre,$edad,$nick,$contrasena,$contenido) = comprobarVariables();
        $categoriaEdad = categoriaEdad($edad);
        $comprobacion = $contenido ? bibliotecaBD::buscarUsuario($nick) : null;
        include __DIR__ . '/../vista/Altaformulario.php';
    }

    public function altaCliente() {
        list($nombre,$edad,$nick,$contrasena,$contenido) = comprobarVariables();
        $categoriaEdad = categoriaEdad($edad);
        $icono = imagenEdad($edad);
        $accion = false;
        if ($contenido && bibliotecaBD::buscarUsuario($nick) === null) {
            $hash = hash("sha256", $contrasena);
            $accion = bibliotecaBD::crearCliente($nombre,$edad,$nick,$hash);
        }
        include __DIR__ . '/../vista/alta.php';
    }

    public function confirmarPedido() {
        exigirSesion(false);
        list($usuario,$titulo,$fecha,$isbn,$contenido) = comprobarVariablesP();
        $usuario = $_SESSION["usuario"];
        include __DIR__ . '/../vista/Altapedido.php';
    }

    public function altaPedido() {
    exigirSesion(false);

    list($usuario,$titulo,$fecha,$isbn,$contenido) = comprobarVariablesP();

    $usuario = $_SESSION["usuario"];

    $accion = $contenido && bibliotecaBD::crearPedido($titulo,$isbn,$fecha,$usuario);

    include __DIR__ . '/../vista/altaP.php';
}

   public function procesarActualizacionCliente() {
    exigirSesion(true);

    list($nombre,$edad,$nick,$contrasena,$contenido) = comprobarVariables();
//La función filter_input nos permite obtener y validar datos externos
// Obtiene el campo "id" enviado por POST y valida que sea un número entero.
// Devuelve false si el valor no es válido o null si el campo no existe.
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    $contenido = $contenido && $id > 0;

    $accion = $contenido && $this->actualizarCliente($id,$nombre,$edad,$nick,hash("sha256",$contrasena));

    include __DIR__ . '/../vista/actualizacionC.php';
}

  public function procesarActualizacionPedido() {
    exigirSesion(true);

    list($usuario,$titulo,$fecha,$isbn,$contenido) = comprobarVariablesP();

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    $contenido = $contenido && $id > 0;

    $accion = $contenido && $this->actualizarPedido($id,$titulo,$isbn,$fecha,$usuario);

    include __DIR__ . '/../vista/actualizacionP.php';
}

    public function validarSesion() {
        session_start();
        $user = $_POST['usuario'] ?? '';
        $clave = $_POST['passw'] ?? '';
        if (is_string($user) && is_string($clave) && $user !== '' && $clave !== '') {
            $resultado = bibliotecaBD::buscarUsuario($user);
            if ($resultado && $resultado[0]['nick_usuario'] === $user && hash_equals($resultado[0]['contrasena'], hash('sha256', $clave))) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = $user;
                $_SESSION['tiempo'] = time();
                $_SESSION['tiempo_inicio'] = time();
                header('Location: ../../index.php');
                exit;
            }
        }
        echo '<h1>Usuario o contraseña incorrectos.</h1><a href="../../index.php">Volver</a>';
    }
    public function cargarFormulario() {
        include __DIR__ . "/../vista/form.php";
    }
    public function cargarAdmin() {
        include __DIR__ . '/../vista/adminVista.php';
    }
    public function cargarLogin() {
        include __DIR__ . '/../includes/login.php';
    }
}
