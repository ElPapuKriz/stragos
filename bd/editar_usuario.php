<?php
session_start();
include_once 'conexion.php';

if (!isset($_SESSION['prioridad']) || $_SESSION['prioridad'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

parse_str(file_get_contents('php://input'), $_PUT);
$id = isset($_PUT['id']) ? intval($_PUT['id']) : 0;
$usuario = $_PUT['usuario'] ?? '';
$nombres = $_PUT['nombres'] ?? '';
$apellidos = $_PUT['apellidos'] ?? '';
$correo = $_PUT['correo'] ?? '';
$celular = $_PUT['celular'] ?? '';
$prioridad = $_PUT['prioridad'] ?? 'usuario';

if (!$id || !$usuario || !$nombres || !$apellidos || !$correo || !$celular || !$prioridad) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos incompletos']);
    exit();
}

try {
    $conexion = new conexion();
    $db = $conexion->getConexion();
    $stmt = $db->prepare('UPDATE usuarios SET usuario=?, nombres=?, apellidos=?, correo=?, celular=?, prioridad=? WHERE id=?');
    $stmt->execute([$usuario, $nombres, $apellidos, $correo, $celular, $prioridad, $id]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'No se pudo actualizar el usuario']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno']);
}
