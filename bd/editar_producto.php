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
$producto = isset($_POST['producto']) ? trim($_POST['producto']) : '';
$precio_antes = isset($_POST['precio_antes']) ? floatval($_POST['precio_antes']) : 0;
$precio_desp = isset($_POST['precio_desp']) ? floatval($_POST['precio_desp']) : 0;
$stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
$imagen_nombre = isset($_POST['imagen']) ? trim($_POST['imagen']) : '';

error_log('=== EDITAR PRODUCTO ===');
error_log("ID: $id, Producto: $producto, Precio Antes: $precio_antes, Precio Desp: $precio_desp, Stock: $stock, Imagen: $imagen_nombre");

// Validar datos
if (!$id || !$producto || $precio_antes === 0 || $precio_desp === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos incompletos']);
    exit();
}

try {
    $conexion = new conexion();
    $db = $conexion->getConexion();
    
    // Obtener producto anterior
    $stmt_viejo = $db->prepare('SELECT imagen FROM productos WHERE id = ?');
    $stmt_viejo->execute([$id]);
    $producto_viejo = $stmt_viejo->fetch(PDO::FETCH_ASSOC);
    
    if (!$producto_viejo) {
        http_response_code(404);
        echo json_encode(['error' => 'Producto no encontrado']);
        exit();
    }
    
    $imagen_final = $producto_viejo['imagen']; // Mantener imagen anterior por defecto
    
    // Si se carga nueva imagen
    if (isset($_FILES['imagen_archivo']) && $_FILES['imagen_archivo']['error'] === 0) {
        error_log('Procesando nueva imagen');
        $archivo = $_FILES['imagen_archivo'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        
        // Validar que sea WebP
        if ($extension !== 'webp') {
            http_response_code(400);
            echo json_encode(['error' => 'Solo se permite el formato WebP']);
            exit();
        }
        
        // Crear nombre de archivo
        $nombre_nuevo = $imagen_nombre . '.webp';
        $ruta_destino = __DIR__ . '/../img/catalogo/' . $nombre_nuevo;
        
        // Eliminar imagen anterior si existe
        if (!empty($producto_viejo['imagen'])) {
            $ruta_vieja = __DIR__ . '/../img/catalogo/' . $producto_viejo['imagen'];
            if (file_exists($ruta_vieja)) {
                unlink($ruta_vieja);
                error_log('Imagen anterior eliminada');
            }
        }
        
        // Subir nueva imagen
        if (!move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al subir la imagen']);
            exit();
        }
        
        $imagen_final = $nombre_nuevo;
        error_log('Nueva imagen subida: ' . $nombre_nuevo);
    }
    
    // Actualizar producto
    $stmt = $db->prepare('UPDATE productos SET producto=?, precio_antes=?, precio_desp=?, stock=?, imagen=? WHERE id=?');
    $resultado = $stmt->execute([$producto, $precio_antes, $precio_desp, $stock, $imagen_final, $id]);
    
    if ($resultado) {
        echo json_encode(['success' => true, 'message' => 'Producto actualizado correctamente']);
    } else {
        echo json_encode(['error' => 'No se pudo actualizar el producto']);
    }
} catch (Exception $e) {
    http_response_code(500);
    error_log('Excepción: ' . $e->getMessage());
    echo json_encode(['error' => 'Error interno: ' . $e->getMessage()]);
}
?>
