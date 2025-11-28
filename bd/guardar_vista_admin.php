<?php
session_start();

// Simple endpoint para guardar la vista actual del admin en la sesión
header('Content-Type: application/json; charset=utf-8');

$tab = isset($_POST['tab']) ? trim($_POST['tab']) : null;
$page = isset($_POST['page']) ? intval($_POST['page']) : null;

if (!$tab) {
    echo json_encode(['success' => false, 'error' => 'Falta el parámetro tab']);
    exit;
}

$_SESSION['admin_view'] = [
    'tab' => $tab,
    'page' => $page
];

echo json_encode(['success' => true, 'saved' => $_SESSION['admin_view']]);

?>
