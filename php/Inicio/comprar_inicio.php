<?php

session_start();

$promo = $_POST['promocion'] ?? '';
$precio_antes = $_POST['precio_antes'] ?? '';
$precio_desp = $_POST['precio_desp'] ?? '';
$ruta = $_POST['ruta'] ?? '';
$id = $_POST['id'] ?? '';

$_SESSION['compra_inicio'] = [
    'promo' => $promo,
    'antes' => $precio_antes,
    'desp' => $precio_desp,
    'ruta' => $ruta
    ,'id' => $id
];

// Redirigir al index
header('Location: /index.php');
exit();
?>
