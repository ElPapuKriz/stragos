<?php
session_start();
include_once 'conexion.php';

if (!isset($_SESSION['prioridad']) || $_SESSION['prioridad'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

if (!isset($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de usuario requerido']);
    exit();
}

$id = intval($_POST['id']);

try {
    $conexion = new conexion();
    $db = $conexion->getConexion();
    $stmt = $db->prepare('DELETE FROM usuarios WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'No se pudo eliminar el usuario']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno']);
}
