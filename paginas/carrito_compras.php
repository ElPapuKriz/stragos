<?php
error_reporting(0);
session_start();

// Eliminar producto si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar']) && isset($_POST['id'])) {
  $id = $_POST['id'];

  if (isset($_SESSION['pedido']) && is_array($_SESSION['pedido'])) {
    foreach ($_SESSION['pedido'] as $key => $producto) {
      if ($producto['id'] == $id) {
        unset($_SESSION['pedido'][$key]);
        $_SESSION['pedido'] = array_values($_SESSION['pedido']); // Reindexar

        //Aqui va controlando la cantidad de productos en el carrito
        // Disminuir el contador solo si es mayor que 0
        if (isset($_SESSION['num_com']) && $_SESSION['num_com'] > 0) {
          $_SESSION['num_com']--;
        }
        break;
      }
    }
  }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Carrito de Compras</title>
  <link rel="stylesheet" href="../css/carrito_compras.css" />
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />
  <style>
    /* Botón Eliminar */
    #btn_eliminar {
      background-color: #e74c3c;
      /* Rojo principal */
      color: #fff;
      /* Texto blanco */
      border: none;
      padding: 8px 12px;
      border-radius: 5px;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.2s ease, transform 0.2s ease;
    }

    #btn_eliminar:hover {
      background-color: #c0392b;
      /* Rojo más oscuro */
      transform: scale(1.05);
    }
  </style>
</head>

<body>

  <header>

    <div class="logo-and-title">
      <a href="../index.php"><img src="../img/logo/logo.webp" alt="Logo de la página" height="50" width="50" /></a>
      <h2>Mi carrito</h2>
    </div>
    <div class="botones">
      <a href="../index.php"><button type="button">Inicio</button></a>
      <a href="../paginas/catalogo.php"><button type="button">Catálogo</button></a>
    </div>
  </header>

  <main>
    <div class="tabla-container">
      <table class="tabla-carrito">
        <tr>
          <th>Producto</th>
          <th>Detalle</th>
          <th>Precio Unitario</th>
          <th>Cantidad</th>
          <th>Eliminar</th>
          <th>Subtotal</th>
        </tr>
        <tbody>
          <?php
          $precio_total = 0;
          if (isset($_SESSION['pedido']) && count($_SESSION['pedido']) > 0) {
            foreach ($_SESSION['pedido'] as $producto) {
              $subtotal = $producto['num_compra'] * $producto['precio_despues'];
              $precio_total += $subtotal;
              echo "<tr class='producto-carrito'>";
              echo "<td><img src='" . $producto['ruta'] . "' width='100px' height='100px' alt='Imagen del producto'></td>";
              echo "<td>" . $producto['nombre'] . "</td>";
              echo "<td class='precio-unitario'>S/. <span class='precio-num' id='producto_" . $producto['id'] . "'> " . $producto['precio_despues'] . "</span></td>";
              echo "<td>
                      <div class='cantidad-control'>
                        <button type='button' class='btn-sumar' onclick='Sumar(this)'>+</button>
                        <span class='cantidad'>" . $producto['num_compra'] . "</span>
                        <input type='hidden' name='num_compra' class='num_compra' value='" . $producto['num_compra'] . "'>
                        <button type='button' class='btn-restar' onclick='Restar(this)'>-</button>
                      </div>
                    </td>";
              echo "<td><form method='POST' style='display:inline;'>
                      <input type='hidden' name='id' value='" . $producto['id'] . "'>
                      <button type='submit' name='eliminar' id='btn_eliminar'>Eliminar</button>
                    </form></td>";
              echo "<td class='subtotal'>S/.<span> " . ($subtotal) . "</span> </td>";
              echo "</tr>";
            }
            // Guardar el total en la sesión para que realizar_compra.php lo use
            $_SESSION['total_carrito'] = $precio_total;
            echo "<tr class='fila-total'>
            <td colspan='5' style='text-align: right;'><strong>Total:</strong></td>
            <td><strong class='total'> S/. " . $precio_total . "</strong></td>
            </tr>";
            // Mostrar la hora actual junto al total
            date_default_timezone_set('America/Lima');
            $hora_actual = date('H:i:s');
            echo "<tr style='display:none;'><td colspan='6'><strong>Hora actual:</strong> $hora_actual</td></tr>";
            echo "<tr style='display:none;'>
<td colspan='6'>Total de productos: " . count($_SESSION['pedido']) . "</td>
</tr>";
          } else {
            echo "<td colspan='6'>Aun no tienes productos en tu carrito.<td>";
          }
          ?>
        </tbody>
      </table>
    </div>
    <?php if (isset($_SESSION['pedido']) && count($_SESSION['pedido']) > 0): ?>
      <div class="metodo-pago-container">

      <?php
      if(!isset($_SESSION["user"])){
        echo '<div style="color: red; font-weight: bold; margin-bottom: 10px;">
          Debes iniciar sesión para proceder con la compra.
          <a href="../login.php" style="color: blue; text-decoration: underline;">Iniciar sesión</a>
        </div>';
      }
      if (isset($_SESSION["user"])) {
        echo '    <form action="../bd/realizar_compra.php" method="POST" enctype="multipart/form-data" style="display:inline;">
          <select id="metodo_pago" name="metodo_pago" required onchange="mostrarYape()">
            <option selected disabled>Método de pago...</option>
            <option value="Recoger en tienda">Efectivo</option>
            <option value="yape">Yape</option>
            <option value="plin">Plin</option>
          </select>

        <!-- Creacion de un nuevo elemento para el método de pago Yape o Plin -->
        <div id="yape" style="display:none;">
          <img src="../img/qr_yape.webp" alt="QR de yape" width="220px" height="250px">
          <label for="yape_numero">Número de Yape:</label>
          <input type="number" id="yape_numero" name="yape_numero" placeholder="Ingresa tu número de Yape" maxlength="9">
          <label for="yape_numero">Comprobante de pago:</label>
        <input type="file" accept="image/*" name="yape_comprobante" id="yape_comprobante">

          <button type="submit" class="comprar-btn" onclick="return confirmarCompra();">Comprar</button>
        </form>
      </div>';
      }
      ?>
    
    <?php endif; ?>
  </main>

  <?php
  
  include_once "./estructura/footer.php";
  
  ?>

  

  <script>
    function Sumar(boton) {
      const fila = boton.closest(".producto-carrito");
      const cantidadElem = fila.querySelector(".cantidad");
      const input = fila.querySelector(".num_compra");
      let cantidad_real = parseInt(cantidadElem.textContent);

      if (cantidad_real < 10) {
        cantidad_real++;
        cantidadElem.textContent = cantidad_real;
        input.value = cantidad_real;
      }
      actualizarSubtotalYTotal();
    }

    function Restar(boton) {
      const fila = boton.closest(".producto-carrito");
      const cantidadElem = fila.querySelector(".cantidad");
      const input = fila.querySelector(".num_compra");
      let cantidad_real = parseInt(cantidadElem.textContent);

      if (cantidad_real > 1) {
        cantidad_real--;
        cantidadElem.textContent = cantidad_real;
        input.value = cantidad_real;
      }
      actualizarSubtotalYTotal();
    }

    function actualizarSubtotalYTotal() {
      let total = 0;
      document.querySelectorAll(".producto-carrito").forEach(fila => {
        const precio = parseFloat(fila.querySelector(".precio-num").textContent);
        const cantidad = parseInt(fila.querySelector(".cantidad").textContent);
        const subtotal = precio * cantidad;

        fila.querySelector(".subtotal span").textContent = subtotal.toFixed(2);
        total += subtotal;
      });
      document.querySelector(".total").textContent = `S/. ${total.toFixed(2)}`;
    }

      function confirmarCompra() {
        const selector = document.getElementById("metodo_pago");
        if (!selector || selector.selectedIndex === 0) {
          alert("Debes seleccionar un método de pago.");
          return false; // Evita el envío del formulario
        }

        // Si eligió Yape o Plin, validar número y comprobante
        if (selector.value === 'yape' || selector.value === 'plin') {
          const numero = document.getElementById('yape_numero');
          const comprobante = document.getElementById('yape_comprobante');
          if (!numero || String(numero.value).trim() === '') {
            alert('Ingresa tu número de Yape/Plin (requerido).');
            return false;
          }
          if (!comprobante || !comprobante.files || comprobante.files.length === 0) {
            alert('Adjunta la imagen del comprobante de pago (requerido).');
            return false;
          }
        }

        return true;
      }

    // Mueve esta función fuera de confirmarCompra
    function mostrarYape() {
      const select = document.getElementById("metodo_pago");
      const yapeDiv = document.getElementById("yape");
      const numero = document.getElementById('yape_numero');
      const comprobante = document.getElementById('yape_comprobante');

      if (select.value === "yape" || select.value === "plin") {
        yapeDiv.style.display = "block";
        if (numero) numero.required = true;
        if (comprobante) comprobante.required = true;
      } else {
        yapeDiv.style.display = "none";
        if (numero) {
          numero.required = false;
          numero.value = '';
        }
        if (comprobante) {
          comprobante.required = false;
          comprobante.value = null;
        }
      }
    }

    
    
  
  </script>


</body>

</html>