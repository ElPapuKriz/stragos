<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['prioridad']) || $_SESSION['prioridad'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Acceso denegado']);
    exit;
}

if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
    echo json_encode(['success' => false, 'error' => 'product_id inválido']);
    exit;
}

$prodId = intval($_POST['product_id']);

include_once 'conexion.php';
$db = new conexion();
$con = $db->getConexion();

try {
    // Crear tabla si no existe
    $con->exec("CREATE TABLE IF NOT EXISTS mas_vendidos (
        product_id INT PRIMARY KEY,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Verificar si ya está marcado
    $sel = $con->prepare('SELECT COUNT(*) AS cnt FROM mas_vendidos WHERE product_id = ?');
    $sel->execute([$prodId]);
    $exists = intval($sel->fetchColumn()) > 0;

    // Contar marcados actualmente
    $countStmt = $con->query('SELECT COUNT(*) FROM mas_vendidos');
    $current = intval($countStmt->fetchColumn());

    if (!$exists) {
        // Intentar marcar: solo si hay menos de 9
        if ($current >= 9) {
            echo json_encode(['success' => false, 'error' => 'Ya hay 9 productos marcados como más vendidos']);
            exit;
        }
        $ins = $con->prepare('INSERT INTO mas_vendidos (product_id) VALUES (?)');
        $ins->execute([$prodId]);
        echo json_encode(['success' => true, 'action' => 'marked', 'current' => $current + 1]);
        exit;
    } else {
        // Desmarcar siempre permitido (no forzar mínimo).
        $del = $con->prepare('DELETE FROM mas_vendidos WHERE product_id = ?');
        $del->execute([$prodId]);
        // Recontar después de eliminar
        $countStmt2 = $con->query('SELECT COUNT(*) FROM mas_vendidos');
        $newCount = intval($countStmt2->fetchColumn());
        echo json_encode(['success' => true, 'action' => 'unmarked', 'current' => $newCount]);
        exit;
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    exit;
}

?>
