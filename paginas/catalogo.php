<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'Tragos</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href='../css/catalogo.css'>
    <link rel="stylesheet" href='../css/carrito_flotante.css'>
    <link rel="stylesheet" href="../css/cb.css">
    <script src="https://kit.fontawesome.com/b271d26b77.js" crossorigin="anonymous"></script>

</head>
<body>
     <?php
     
    include_once __DIR__ . "/estructura/header_main.php";
    getHeader("catalogo");
     
     ?>
	
	        <!-- CARRITO DE COMPRA-->
    <div class="carrito_compra">
        <a href="/paginas/carrito_compras.php"><img src="/img/carrito/carrito.webp"  alt="carrito"></a>
        <div class="numero_compra">
            <span class="num_compra">
                <?php 
                if(!isset($_SESSION['num_com'])){
                    echo '0';
                }else{
                    echo $_SESSION['num_com'];
                      /*session_destroy()*/; 
                    
                };
            ?></span>
        </div>
    </div>
	
    <section>
    <!-- <img src="Promocion principal" alt="promo_principal" > -->
    <h1>NUESTRO AMPLIO CATALOGO</h1>
    <?php
    // Incluir el archivo de catálogo de productos - esto es necesario para acceder a las promociones del catálogo.
    $destinario = 'catalogo';
    // Página actual desde query string
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    include_once __DIR__ . "/../php/comprobacion_promos.php";

    // Mostrar paginación también debajo del título
    if (isset($pagination_html) && $pagination_html !== '') {
        echo $pagination_html;
    }
    ?>

    <div class="promociones">

    <?php
    // Mostrar las promociones (HTML generado por comprobacion_promos.php)
    if (isset($products_html) && $products_html !== '') {
        echo $products_html;
    }

    include_once __DIR__ . "/../php/modal_producto.php";
    ?>
    </div>
    <?php
    // Imprimir paginación (generada por comprobacion_promos.php) fuera del contenedor de productos
    if (isset($pagination_html) && $pagination_html !== '') {
        echo $pagination_html;
    }
    ?>
    

    </section>
   
    <?php
    
    include_once __DIR__ . "/estructura/footer.php";
    
    ?>


<script src="../js/botones_carrito.js"></script>
<!-- Botón flotante -->
<div id="chat-button" title="Abrir chat">💬</div>

<!-- Ventana del chat -->
<div id="chat-window" role="dialog" aria-hidden="true">
    <div id="chat-header">
        <div>Asistente S'Tragos</div>
        <div style="font-size:18px;cursor:pointer" id="chat-close" aria-label="Cerrar">✖</div>
    </div>

    <!-- botones rápidos -->
    <div class="chat-actions" aria-hidden="false">
        <button class="action-btn" data-action="ubicacion">Ubicación</button>
        <button class="action-btn" data-action="pedir">Pedir</button>
        <button class="action-btn" data-action="horarios">Horarios</button>
    </div>

    <!-- mensajes -->
    <div id="chat-messages" aria-live="polite">
        <div class="bot-message">Hola 👋 — soy el asistente de S'Tragos. ¿En qué puedo ayudarte?</div>
    </div>

    <!-- input -->
    <div id="chat-input-container">
        <input id="chat-input" type="text" placeholder="Escribe un mensaje..." />
        <button id="chat-send">Enviar</button>
    </div>
</div>
<script src="../js/boton_dark.js"></script>
<script src="../js/logeado.js"></script>
<script src="../js/cb.js"></script>
</body>
</html>