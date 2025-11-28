<?php
date_default_timezone_set('America/Lima');
session_start();
include_once "modelos.php";

// Validar existencia de pedido y método de pago
if (!isset($_SESSION['pedido']) || count($_SESSION['pedido']) === 0 || !isset($_POST['metodo_pago'])) {
    header('Location: ../paginas/carrito_compras.php');
    exit();
}

$metodo_pago = $_POST['metodo_pago'] === 'Recoger en tienda' ? 'recojo' : $_POST['metodo_pago'];
$usuario = isset($_SESSION['user']) ? $_SESSION['user'] : 'invitado';
$fecha = date('Y-m-d');
$hora = date('H:i:s');
$estado = 'pendiente';
$pedido_str = implode(',', array_map(function($p){ return $p['nombre']; }, $_SESSION['pedido']));
$total = isset($_SESSION['total_carrito']) ? floatval($_SESSION['total_carrito']) : 0;

$db = new modelos();
$con = $db->getConexion();

try {
    // Iniciar transacción: insertar pedido y actualizar stocks
    $con->beginTransaction();
    // Preparar columnas dinámicas en caso se hayan agregado campos para comprobante/yape
    $cols = ['metodo_de_pago','pedidos','fecha','hora','estado','usuario','total'];
    $placeholders = array_fill(0, count($cols), '?');
    $values = [$metodo_pago, $pedido_str, $fecha, $hora, $estado, $usuario, $total];

    // Comprobar si la tabla pedidos tiene columnas 'comprobante' o 'yape_numero'
    $hasComprobante = false;
    $hasYape = false;
    try {
        $c1 = $con->query("SHOW COLUMNS FROM pedidos LIKE 'comprobante'");
        $hasComprobante = ($c1 && $c1->fetch());
    } catch (Exception $e) { $hasComprobante = false; }
    try {
        $c2 = $con->query("SHOW COLUMNS FROM pedidos LIKE 'yape_numero'");
        $hasYape = ($c2 && $c2->fetch());
    } catch (Exception $e) { $hasYape = false; }

    // Manejar subida de comprobante si aplica
    $comprobanteNombre = null;
    if (($metodo_pago === 'yape' || $metodo_pago === 'plin') && isset($_FILES['yape_comprobante']) && $_FILES['yape_comprobante']['error'] === UPLOAD_ERR_OK) {
        $upload = $_FILES['yape_comprobante'];
        $origName = $upload['name'];
        $ext = pathinfo($origName, PATHINFO_EXTENSION);
        $safeUser = preg_replace('/[^A-Za-z0-9_-]/', '', $usuario);
        $comprobanteNombre = 'comprobante_de_pago_' . $safeUser . '_' . time() . '.' . ($ext ? $ext : 'jpg');
        $destDir = __DIR__ . '/../img/comprobante/';
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }
        $destPath = $destDir . $comprobanteNombre;
        if (!move_uploaded_file($upload['tmp_name'], $destPath)) {
            throw new Exception('No se pudo mover el archivo de comprobante.');
        }
    }

    // Si corresponde, añadir columnas y valores
    if ($hasComprobante && $comprobanteNombre !== null) {
        $cols[] = 'comprobante';
        $placeholders[] = '?';
        $values[] = $comprobanteNombre;
    }
    if ($hasYape && isset($_POST['yape_numero']) && trim($_POST['yape_numero']) !== '') {
        $cols[] = 'yape_numero';
        $placeholders[] = '?';
        $values[] = trim($_POST['yape_numero']);
    }

    $sql = "INSERT INTO pedidos (" . implode(',', $cols) . ") VALUES (" . implode(',', $placeholders) . ")";
    $stmt = $con->prepare($sql);
    $stmt->execute($values);

    // Actualizar stock por cada producto del pedido (si tiene id)
    foreach ($_SESSION['pedido'] as $item) {
        $qty = isset($item['num_compra']) ? intval($item['num_compra']) : 0;
        $prodId = isset($item['id']) ? trim((string)$item['id']) : '';

        if ($qty <= 0) continue;

        if ($prodId !== '' && is_numeric($prodId)) {
            // Bloquear fila (SELECT FOR UPDATE) y comprobar stock
            $sel = $con->prepare('SELECT stock FROM productos WHERE id = ? FOR UPDATE');
            $sel->execute([$prodId]);
            $row = $sel->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                // Producto no encontrado -> rollback
                throw new Exception('Producto con id ' . $prodId . ' no encontrado');
            }
            $stock_actual = intval($row['stock']);
            if ($stock_actual < $qty) {
                throw new Exception('Stock insuficiente para el producto: ' . ($item['nombre'] ?? $prodId));
            }

            $upd = $con->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?');
            $upd->execute([$qty, $prodId]);
        } else {
            // No hay id: no se puede actualizar stock de forma fiable
            // Opcional: intentar buscar por nombre/ruta, pero eso puede ser inseguro.
            // Por ahora, omitimos y continuamos.
            continue;
        }
    }

    $con->commit();

    // Guardar referencia de compra en sesión y limpiar carrito
    $_SESSION['compras'] = $_SESSION['pedido'];
    unset($_SESSION['pedido']);
    unset($_SESSION['num_com']);
    unset($_SESSION['total_carrito']);

    header('Location: ../paginas/usuario/compras.php');
    exit();

} catch (Exception $e) {
    // Revertir en caso de error
    if ($con->inTransaction()) {
        $con->rollBack();
    }
    // Guardar mensaje de error en sesión para mostrar al usuario (opcional)
    $_SESSION['flash_error'] = 'Error al procesar la compra: ' . $e->getMessage();
    header('Location: ../paginas/carrito_compras.php');
    exit();
}
