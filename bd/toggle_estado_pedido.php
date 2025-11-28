<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Solo administradores
if (!isset($_SESSION['prioridad']) || $_SESSION['prioridad'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Acceso denegado']);
    exit;
}

if (!isset($_POST['n_pedido']) || !is_numeric($_POST['n_pedido'])) {
    echo json_encode(['success' => false, 'error' => 'n_pedido inválido']);
    exit;
}

$n = intval($_POST['n_pedido']);

include_once 'conexion.php';
$db = new conexion();
$con = $db->getConexion();

try {
    // Obtener estado actual
    $sel = $con->prepare('SELECT estado FROM pedidos WHERE n_pedido = ?');
    $sel->execute([$n]);
    $row = $sel->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        echo json_encode(['success' => false, 'error' => 'Pedido no encontrado']);
        exit;
    }

    $estado_actual = $row['estado'];
    $nuevo = ($estado_actual === 'pendiente') ? 'resuelto' : 'pendiente';

    $upd = $con->prepare('UPDATE pedidos SET estado = ? WHERE n_pedido = ?');
    $upd->execute([$nuevo, $n]);

    echo json_encode(['success' => true, 'n_pedido' => $n, 'nuevo_estado' => $nuevo]);
    exit;
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    exit;
}

?>
