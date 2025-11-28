<?php

include_once 'conexion.php';
include_once 'comprobacion_contra.php';

class modelos{

    private $con;

    public function getConexion() {
        return $this->con;
    }

    public function __construct() {
        $this->con = new conexion();
        $this->con = $this->con->getConexion();
    }


    // Método para registrar un usuario

    function registerUser($usu,$nom,$ape,$email,$pass,$cel){
    session_start();
    try {

        if(!$this->con){
            throw new Exception("Error al conectarse con la base de datos.");
        }
        
        $consulta = "INSERT INTO usuarios(Usuario,Nombres,Apellidos,Correo,Contraseña,Celular,Prioridad)VALUES(:Usuario,:Nombres,:Apellidos,:Correo,:Contrasena,:Celular,:Prioridad)";
        $sql = $this->con->prepare($consulta);

        $sql->bindParam(":Usuario", $usu);
        $sql->bindParam(':Nombres', $nom);
        $sql->bindParam(':Apellidos', $ape);
        $sql->bindParam(':Correo', $email);
        $sql->bindParam(':Contrasena', $pass);
        $sql->bindParam(':Celular', $cel);
        $prioridad = 'usuario';
        $sql->bindParam(':Prioridad', $prioridad);
        
        $sql->execute();

        if($sql->rowCount() > 0){
            $_SESSION['flash_message'] = ['type' => 'success', 'msg' => '¡Registro exitoso! 🗿🍷'];
        } else {
            $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'No se pudo registrar el usuario. 😞'];
        }
    } catch (Exception $e) {
        $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Ocurrió un error al registrar el usuario. ' . $e->getMessage() . ' 😢'];
    } catch (PDOException $e) {
        $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Error de base de datos: ' . $e->getMessage().'🙄'];
    }
    header("Location: ../index.php");
    exit();
}

////Obtener productos de la base de datos

        function obtenerProductos($ruta_img) {

        $consulta = "SELECT id, producto,precio_antes, precio_desp, imagen, stock FROM productos";

        $sql = $this->con->query($consulta);
        $productos = [];

        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
            $imagen_nombre = $row['imagen'];
            // Si el nombre no tiene extensión, asumir .webp
            $ext = pathinfo($imagen_nombre, PATHINFO_EXTENSION);
            if ($ext === '' || $ext === null) {
                $imagen_nombre .= '.webp';
            }
            // Asegurar una sola barra entre ruta y nombre
            $row['imagen'] = rtrim($ruta_img, '/') . '/' . $imagen_nombre;
            $productos[] = $row; // Agrega el producto al array
        }
        return $productos;
    }

        function obtenerProductosPorIds($ruta_img,$ids) {
        $in  = str_repeat('?,', count($ids) - 1) . '?';
        $sql = "SELECT id, id, producto,precio_antes, precio_desp, imagen, stock FROM productos WHERE id IN ($in)";
        $stmt = $this->con->prepare($sql);
        $stmt->execute($ids);
        $productos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $imagen_nombre = $row['imagen'];
            $ext = pathinfo($imagen_nombre, PATHINFO_EXTENSION);
            if ($ext === '' || $ext === null) {
                $imagen_nombre .= '.webp';
            }
            $row['imagen'] = rtrim($ruta_img, '/') . '/' . $imagen_nombre;
            $productos[] = $row;
        }
        return $productos;
    }

    // Método para obtener todos los usuarios
    function obtenerUsuarios() {
        $consulta = "SELECT id, usuario, nombres, apellidos, correo, celular, prioridad FROM usuarios ORDER BY usuario ASC";
        $sql = $this->con->query($consulta);
        $usuarios = [];

        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
            $usuarios[] = $row;
        }
        return $usuarios;
    }

} 

?>