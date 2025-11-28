<?php
session_start();

if (!isset($_GET['token'])) {
    die("❌ Token no proporcionado");
}

$token_recibido = $_GET['token'];

// Verificar si existe en sesión
if (!isset($_SESSION['token']) || !isset($_SESSION['expiracion_token'])) {
    die("❌ No hay token activo o ya expiró.");
}

// Verificar expiración
if (time() > $_SESSION['expiracion_token']) {
    // El token ya expiró
    unset($_SESSION['token']);
    unset($_SESSION['expiracion_token']);
    die("⏰ Token expirado. Solicita uno nuevo.");
}

// Verificar que coincida
if (hash_equals($_SESSION['token'], $token_recibido)) {
    // Token válido
    header("Location: cambiar_contra_olvidada.php");
} else {
    echo "❌ Token inválido.";
}
