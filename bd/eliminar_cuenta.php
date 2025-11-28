<?php
session_start();
include_once "conexion.php";

// Verificamos si está logueado
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

try {
    $conexion = new conexion();
    $conexion = $conexion->getConexion();

    $usuario = $_SESSION['user'];

    // Eliminar de la base de datos
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuario]);

    // Cerrar sesión
    session_unset();
    session_destroy();

    // Redirigir al index
    header("Location: ../index.php");
    exit();

} catch (PDOException $e) {
    error_log("Error eliminando cuenta: " . $e->getMessage());
    echo "Ocurrió un error al eliminar la cuenta.";
}
?>
