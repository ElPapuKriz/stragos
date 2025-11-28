<?php
session_start();
include_once 'conexion.php';

// Verificar que el usuario sea admin
if (!isset($_SESSION['prioridad']) || $_SESSION['prioridad'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de producto no válido']);
    exit();
}

try {
    $conexion = new conexion();
    $db = $conexion->getConexion();
    
    // Obtener información del producto (para eliminar la imagen)
    $stmt_get = $db->prepare('SELECT imagen FROM productos WHERE id = ?');
    $stmt_get->execute([$id]);
    $producto = $stmt_get->fetch(PDO::FETCH_ASSOC);
    
    if (!$producto) {
        http_response_code(404);
        echo json_encode(['error' => 'Producto no encontrado']);
        exit();
    }
    
    // Eliminar imagen del servidor
    if (!empty($producto['imagen'])) {
        $ruta_imagen = __DIR__ . '/../img/catalogo/' . $producto['imagen'];
        if (file_exists($ruta_imagen)) {
            unlink($ruta_imagen);
        }
    }
    
    // Eliminar producto de la BD
    $stmt = $db->prepare('DELETE FROM productos WHERE id = ?');
    $resultado = $stmt->execute([$id]);
    
    if ($resultado && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Producto eliminado correctamente']);
    } else {
        echo json_encode(['error' => 'No se pudo eliminar el producto']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno: ' . $e->getMessage()]);
}
?>
