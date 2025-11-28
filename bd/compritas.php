<?php
session_start();
  include_once 'conexion.php';
  $conexionDB = new conexion();
  $conexion = $conexionDB->getConexion();
  $usuario = $_SESSION['user'];
  $sql = "SELECT n_pedido, metodo_de_pago, pedidos, fecha, hora, estado, usuario, total, yape_numero, comprobante FROM pedidos WHERE usuario = ? ORDER BY fecha DESC, hora DESC";
  $stmt = $conexion->prepare($sql);
  $stmt->execute([$usuario]);
  $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
  if ($pedidos && count($pedidos) > 0) {
    // Invertir el array para mostrar los pedidos del más antiguo al más reciente
    $pedidos = array_reverse($pedidos);
    foreach ($pedidos as $pedido) {
      echo '<div class="tarjeta-compra">';
      echo '<div class="detalle-compra">';
      echo '<p><strong>Fecha:</strong> ' . htmlspecialchars($pedido['fecha']) . '</p>';
      echo '<p><strong>Hora:</strong> ' . htmlspecialchars($pedido['hora']) . '</p>';
      $estado_raw = isset($pedido['estado']) ? trim($pedido['estado']) : '';
      $estado_cls = strtolower($estado_raw);
      // Normalizar clases válidas
      $allowed = ['pendiente','resuelto','cancelado'];
      if (!in_array($estado_cls, $allowed)) $estado_cls = 'pendiente';
      echo '<p><strong>Estado: </strong><span class="pedido-estado ' . htmlspecialchars($estado_cls) . '">' . htmlspecialchars($estado_raw) . '</span></p>';
      echo '<p><strong>N° Pedido:</strong> C' . str_pad($pedido['n_pedido'], 3, '0', STR_PAD_LEFT) . '</p>';
      echo '<p><strong>Método de Pago:</strong> ' . htmlspecialchars($pedido['metodo_de_pago']) . '</p>';
      // Mostrar número Yape/Plin si existe
      if (!empty($pedido['yape_numero'])) {
        echo '<p><strong>Yape/Plin:</strong> ' . htmlspecialchars($pedido['yape_numero']) . '</p>';
      }
      echo '</div>';
      echo '<div class="productos-compra">';
      echo '<p><strong>Productos:</strong></p>';
      echo '<ul>';
      $productos = explode(',', $pedido['pedidos']);
      foreach ($productos as $prod) {
        echo '<li>' . htmlspecialchars($prod) . '</li>';
      }
      echo '</ul>';
      echo '<p class="total-compra"><strong>Total:</strong> S/. ' . number_format($pedido['total'], 2) . '</p>';
      echo '</div>';
      echo '</div>';
    }
  } else {
    echo '<p>No has realizado ninguna compra aún.</p>';
  }
  ?>