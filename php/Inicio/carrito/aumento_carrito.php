<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    session_start();

    // Inicializar contador de elementos distintos si no existe
    if (!isset($_SESSION['num_com'])) {
        $_SESSION['num_com'] = 0;
    }

    // Crear estructura del pedido entrante
    $pedido = [
        'id' => isset($_POST['id']) ? $_POST['id'] : '',
        'ruta' => isset($_POST['ruta']) ? $_POST['ruta'] : '',
        'nombre' => isset($_POST['nombre']) ? $_POST['nombre'] : '',
        'precio_antes' => isset($_POST['precio_antes']) ? $_POST['precio_antes'] : 0,
        'precio_despues' => isset($_POST['precio_despues']) ? $_POST['precio_despues'] : 0,
        'num_compra' => isset($_POST['num_compra']) ? intval($_POST['num_compra']) : 1,
    ];

    // Generar una clave única del pedido: preferir id si existe, si no usar hash de ruta+nombre
    if (isset($pedido['id']) && trim((string)$pedido['id']) !== '') {
        $pedido_key = 'id:' . (string)$pedido['id'];
    } else {
        $pedido_key = 'hash:' . md5($pedido['ruta'] . '|' . $pedido['nombre']);
    }
    $pedido['key'] = $pedido_key;

    if (!isset($_SESSION['pedido']) || !is_array($_SESSION['pedido'])) {
        $_SESSION['pedido'] = [];
    }

    // Si se proporcionó id numérico, comprobar stock en la BD antes de añadir
    $needs_check = false;
    $prodId = '';
    $requested_qty = max(1, intval($pedido['num_compra']));
    if (isset($pedido['id']) && trim((string)$pedido['id']) !== '' && is_numeric($pedido['id'])) {
        $needs_check = true;
        $prodId = intval($pedido['id']);
    }

    if ($needs_check) {
        include_once __DIR__ . '/../../../bd/conexion.php';
        $cn = new conexion();
        $db = $cn->getConexion();

        // obtener stock actual
        $s = $db->prepare('SELECT stock FROM productos WHERE id = ?');
        $s->execute([$prodId]);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        if (!$r) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
            exit;
        }
        $stock_actual = intval($r['stock']);

        // calcular cantidad existente en carrito para este item
        $existing_qty = 0;
        foreach ($_SESSION['pedido'] as $it) {
            // determinar clave del item existente
            if (isset($it['key']) && trim((string)$it['key']) !== '') {
                $it_key = $it['key'];
            } else {
                if (isset($it['id']) && trim((string)$it['id']) !== '') {
                    $it_key = 'id:' . (string)$it['id'];
                } else {
                    $it_key = 'hash:' . md5((isset($it['ruta']) ? $it['ruta'] : '') . '|' . (isset($it['nombre']) ? $it['nombre'] : ''));
                }
            }
            if ($it_key === $pedido_key) {
                $existing_qty = isset($it['num_compra']) ? intval($it['num_compra']) : 0;
                break;
            }
        }

        if ($existing_qty + $requested_qty > $stock_actual) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'No tenemos stock de este producto']);
            exit;
        }
    }

    // Si llegamos aquí, hay stock (o no se pudo verificar), proceder a añadir/actualizar carrito
    $found = false;
    foreach ($_SESSION['pedido'] as $key => $item) {
        if (isset($item['key']) && trim((string)$item['key']) !== '') {
            $item_key = $item['key'];
        } else {
            if (isset($item['id']) && trim((string)$item['id']) !== '') {
                $item_key = 'id:' . (string)$item['id'];
            } else {
                $item_key = 'hash:' . md5((isset($item['ruta']) ? $item['ruta'] : '') . '|' . (isset($item['nombre']) ? $item['nombre'] : ''));
            }
        }
        if ($item_key === $pedido_key) {
            $existing_qty = isset($item['num_compra']) ? intval($item['num_compra']) : 0;
            $_SESSION['pedido'][$key]['num_compra'] = $existing_qty + $pedido['num_compra'];
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['pedido'][] = $pedido;
        $_SESSION['num_com']++;
    }

    // Responder JSON con estado actualizado
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'num_com' => $_SESSION['num_com']]);
    exit;
}





?>