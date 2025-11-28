<?php
session_start();
// Si el usuario no ha iniciado sesión, redirigir al login
if (!isset($_SESSION['user'])) {
  header("Location: ../index.php");
  exit();
}

// Obtener datos actualizados desde la base de datos
include_once "../../bd/conexion.php";
$conexionDB = new conexion();
$conexion = $conexionDB->getConexion();
$usuario = $_SESSION['user'];
$stmt = $conexion->prepare("SELECT nombres, apellidos, correo, celular FROM usuarios WHERE usuario = ?");
$stmt->execute([$usuario]);
$datos = $stmt->fetch(PDO::FETCH_ASSOC);
$nombres   = $datos['nombres'] ?? '';
$apellidos = $datos['apellidos'] ?? '';
$correo    = $datos['correo'] ?? '';
$celular   = $datos['celular'] ?? '';
?>