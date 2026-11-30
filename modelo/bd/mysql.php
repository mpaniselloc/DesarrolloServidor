<?php
class bibliotecaBD {
    private static $conexion = null;
    //Crear conexión en caso de no estar creada
    private static function conexionBD(){
        $config = parse_ini_file(__DIR__ ."/../../config.ini");
        if (self::$conexion === null){
            self::$conexion = new mysqli($config['server'],$config['user'],$config['pasw'],$config['bd']);
        if (self::$conexion->connect_error){
            die("Error en la conexión.");
        }
        self::$conexion->set_charset('utf8mb4');
        }
        return self::$conexion;
    }
    private static function preparar($conexion,$consulta,...$parametros){
        $preparacion = $conexion->prepare($consulta);
        if($parametros){
            $tipos='';
            foreach($parametros as $parametro){
                $tipos .= is_int($parametro) ? 'i':'s';
            }
            $preparacion->bind_param($tipos,...$parametros);
    }
    return $preparacion;
}
    //Met estatico para insertar datos
    private static function consultaInsercion($consulta,...$parametros){
        $conexion = self::conexionBD();
        $preparacion = self::preparar($conexion,$consulta,...$parametros);
        $resultado = $preparacion->execute();
        $preparacion->close();
        return $resultado;
    }
    
    //Met estatico para lectura
    private static function consultaLectura($consulta,...$parametros) {
        $conexion = self::conexionBD();
        $preparacion = self::preparar($conexion,$consulta,...$parametros);
        $preparacion->execute();
        
        $resultado = $preparacion->get_result();

        //Comprobación de resultados
        if($resultado->num_rows > 0){
            $filas = $resultado->fetch_all(MYSQLI_ASSOC);
            $preparacion->close();
            return $filas;
             
        } else {
            $preparacion->close();
            return null;
        }

    }


    public static function listadoClientes() {
        $consulta = "SELECT * FROM `usuarios`";
        return self::consultaLectura($consulta);
    }

    public static function cargarCliente($id) {
        $consulta = "SELECT * FROM `usuarios` WHERE `id`=?";
        return self::consultaLectura($consulta, $id);
    }

    public static function listadoPedidos() {
        $consulta = "SELECT * FROM `pedidos`";
        return self::consultaLectura($consulta);
    }

    public static function cargarPedido($id) {
        $consulta = "SELECT * FROM `pedidos` WHERE `id`=?";
        return self::consultaLectura($consulta, $id);
    }

    public static function buscarUsuario($nick) {
        $consulta = "SELECT * FROM `usuarios` WHERE `nick_usuario`=?";
        return self::consultaLectura($consulta, $nick);
    }

    public static function actualizarCliente($id,$nombre,$edad,$nick,$contrasena) {
        $consulta = "UPDATE `usuarios` SET `nombre`=?,`edad`=?,`nick_usuario`=?, `contrasena`=? WHERE `id`=?";
        return self::consultaInsercion($consulta,$nombre,$edad,$nick,$contrasena,$id);
    }

    public static function eliminarCliente($id) {
        $consulta = "DELETE FROM `usuarios` WHERE `id`=?";
        return self::consultaInsercion($consulta,$id);
    }

    public static function actualizarPedido($id,$titulo,$isbn,$fecha,$usuario) {
        $consulta = "UPDATE `pedidos` SET `titulo`=?,`isbn`=?,`fecha`=?, `usuario`=? WHERE `id`=?";
        return self::consultaInsercion($consulta,$titulo,$isbn,$fecha,$usuario,$id);
    }

    public static function eliminarPedido($id) {
        $consulta = "DELETE FROM `pedidos` WHERE `id`=?";
        return self::consultaInsercion($consulta,$id);
    }

    public static function crearCliente($nombre,$edad,$nick,$contrasena) {
        $consulta = "INSERT INTO `usuarios` (`nombre`,`edad`,`nick_usuario`,`contrasena`) VALUES (?,?,?,?)";
        return self::consultaInsercion($consulta,$nombre,$edad,$nick,$contrasena);
    }

    public static function crearPedido($titulo,$isbn,$fecha,$usuario) {
        $consulta = "INSERT INTO `pedidos` (`titulo`,`isbn`,`fecha`,`usuario`) VALUES (?,?,?,?)";
        return self::consultaInsercion($consulta,$titulo,$isbn,$fecha,$usuario);
    }

    public static function cerrarConexion() {
        if (self::$conexion !== null){
            self::$conexion->close();
            self::$conexion = null;
        }
    }

}

