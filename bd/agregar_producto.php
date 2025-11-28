<?php
session_start();
include_once 'conexion.php';
include_once 'modelos.php';

error_log('=== AGREGAR PRODUCTO ===');
error_log('POST: ' . print_r($_POST, true));
error_log('FILES: ' . print_r($_FILES, true));
error_log('SESSION prioridad: ' . ($_SESSION['prioridad'] ?? 'NO SET'));

// Verificar que el usuario sea admin
if (!isset($_SESSION['prioridad']) || $_SESSION['prioridad'] !== 'admin') {
    http_response_code(403);
    error_log('Error: No es admin');
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

$producto = isset($_POST['producto']) ? trim($_POST['producto']) : '';
$precio_antes = isset($_POST['precio_antes']) ? floatval($_POST['precio_antes']) : 0;
$precio_desp = isset($_POST['precio_desp']) ? floatval($_POST['precio_desp']) : 0;
$stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
$imagen_nombre = isset($_POST['imagen']) ? trim($_POST['imagen']) : '';

error_log("Datos: producto=$producto, precio_antes=$precio_antes, precio_desp=$precio_desp, stock=$stock, imagen_nombre=$imagen_nombre");

// Validar datos
if (!$producto || $precio_antes === 0 || $precio_desp === 0 || !$imagen_nombre) {
    http_response_code(400);
    error_log('Error: Datos incompletos');
    echo json_encode(['error' => 'Datos incompletos', 'debug' => "producto=$producto, precio_antes=$precio_antes, precio_desp=$precio_desp, imagen_nombre=$imagen_nombre"]);
    exit();
}

try {
    $conexion = new conexion();
    $db = $conexion->getConexion();
    
    $imagen_final = '';
    
    // Procesar imagen si está presente
    if (isset($_FILES['imagen_archivo']) && $_FILES['imagen_archivo']['error'] === 0) {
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
        
        // Verificar que no exista ya
        if (file_exists($ruta_destino)) {
            http_response_code(400);
            echo json_encode(['error' => 'La imagen ya existe. Usa otro nombre']);
            exit();
        }
        
        // Subir imagen
        if (!move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al subir la imagen']);
            exit();
        }
        
        $imagen_final = $nombre_nuevo;
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'La imagen es requerida']);
        exit();
    }
    
    // Insertar en la base de datos
    $stmt = $db->prepare('INSERT INTO productos (producto, precio_antes, precio_desp, stock, imagen) VALUES (?, ?, ?, ?, ?)');
    $resultado = $stmt->execute([$producto, $precio_antes, $precio_desp, $stock, $imagen_final]);
    
    if ($resultado) {
        echo json_encode(['success' => true, 'message' => 'Producto agregado correctamente']);
    } else {
        // Eliminar imagen si falla la inserción
        unlink($ruta_destino);
        echo json_encode(['error' => 'No se pudo agregar el producto']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno: ' . $e->getMessage()]);
}
?>
