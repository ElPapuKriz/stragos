<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Solo administradores pueden consultar pedidos de otros usuarios
if (!isset($_SESSION['prioridad']) || $_SESSION['prioridad'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Acceso denegado']);
    exit;
}

if (!isset($_POST['usuario']) || trim($_POST['usuario']) === '') {
    echo json_encode(['success' => false, 'error' => 'Falta usuario']);
    exit;
}

$usuario = trim($_POST['usuario']);

include_once 'conexion.php';
$db = new conexion();
$con = $db->getConexion();

try {
    $sql = "SELECT n_pedido, metodo_de_pago, pedidos, fecha, hora, estado, total, yape_numero, comprobante FROM pedidos WHERE usuario = ? ORDER BY fecha DESC, hora DESC";
    $stmt = $con->prepare($sql);
    $stmt->execute([$usuario]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'usuario' => $usuario, 'pedidos' => $rows]);
    exit;
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    exit;
}

?>
