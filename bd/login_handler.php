<?php
// login_handler.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include_once "conexion.php";

$conexion = new conexion();
$conexion = $conexion->getConexion();

function set_flash($type, $msg) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'msg'  => $msg
    ];
}

// Verificar que llegaron los datos del formulario
if (!isset($_POST['user']) || trim($_POST['user']) === '' || !isset($_POST['pass']) || $_POST['pass'] === '') {
    set_flash('error', 'Debes completar usuario y contraseña.');
    header("Location: ../login.php");
    exit();
}

$usuario = trim($_POST['user']);
$password = $_POST['pass'];

try {
    if (!$conexion) {
        throw new Exception("Error de conexión a la base de datos.");
    }

    // Verificar usuario y contraseña
    $consulta = "SELECT usuario FROM usuarios WHERE usuario = ? AND contraseña = ? LIMIT 1";
    $stmt = $conexion->prepare($consulta);
    $stmt->execute([$usuario, $password]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        set_flash('error', 'Usuario o contraseña incorrecta.');
        header("Location: ../login.php");
        exit();
    }

    // Éxito: regenerar sesión y guardar usuario
    session_regenerate_id(true);
    $_SESSION['user'] = $row['usuario'];

    // Consultar datos adicionales
    $consultaDatos = "SELECT nombres, apellidos, correo, celular, prioridad 
                      FROM usuarios 
                      WHERE usuario = ? LIMIT 1";
    $stmtDatos = $conexion->prepare($consultaDatos);
    $stmtDatos->execute([$usuario]);
    $datosUsuario = $stmtDatos->fetch(PDO::FETCH_ASSOC);

    // Guardar datos en sesión
    $_SESSION['nombres'] = $datosUsuario['nombres'];
    $_SESSION['apellidos'] = $datosUsuario['apellidos'];
    $_SESSION['correo'] = $datosUsuario['correo'];
    $_SESSION['celular'] = $datosUsuario['celular'];
    $_SESSION['prioridad'] = strtolower($datosUsuario['prioridad']);

    // Redirigir según prioridad
    if ($_SESSION['prioridad'] === 'admin') {
        header("Location: ../paginas/administrador.php");
    } else {
        header("Location: ../index.php");
    }
    exit();



} catch (PDOException $e) {
    error_log("Error de BD en login: " . $e->getMessage());
    set_flash('error', 'Ocurrió un error interno. Intenta más tarde.');
    header("Location: ../index.php");
    exit();
} catch (Exception $e) {
    error_log("Error general en login: " . $e->getMessage());
    set_flash('error', 'Error interno del sistema.');
    header("Location: ../index.php");
    exit();
}
