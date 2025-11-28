<?php
session_start();
$_SESSION["ruta_absoluta"] = "http://localhost";
?>
<!-- comentario prueba -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>S'Tragos</title>

    <!-- CSS existentes -->
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/logeado.css">
    <link rel="stylesheet" href="./css/carrito_flotante.css">
    <link rel="stylesheet" href="./css/cb.css">

    <!-- NUEVOS CSS -->
    <link rel="stylesheet" href="./css/slider_main.css">
    <link rel="stylesheet" href="./css/slider_low.css">
    <link rel="stylesheet" href="./css/chat.css">

    <script src="https://kit.fontawesome.com/b271d26b77.js" crossorigin="anonymous"></script>
</head>
<body>

<?php 
include_once "./paginas/estructura/header_main.php";
getHeader("inicio");
?>

<main> 

<!-- CARRITO -->
<div class="carrito_compra">
    <a href="./paginas/carrito_compras.php"><img src="./img/carrito/carrito.webp" alt="carrito"></a>
    <div class="numero_compra">
        <span class="num_compra">
            <?= isset($_SESSION['num_com']) ? $_SESSION['num_com'] : '0' ?>
        </span>
    </div>
</div>

<!-- SLIDER PRINCIPAL -->
<section>
    <div class="promo-slider" id="sliderPrincipal">
        <button class="btn-prev" aria-label="Anterior">‹</button>
        <div class="inner"></div>
        <button class="btn-next" aria-label="Siguiente">›</button>
    </div>
</section>

<div class="vendido">
    <h1>LOS MÁS VENDIDOS</h1> 
</div>

<div class="promociones">
    <?php
    // ---- Corregido: definimos $destinario antes del include ----
    $destinario = 'inicio';
    include_once __DIR__ . "/php/comprobacion_promos.php";
    // Mostrar los productos generados por comprobacion_promos.php
    if (isset($products_html) && $products_html !== '') {
        echo $products_html;
    }
    include_once __DIR__ . "/php/modal_producto.php";
    ?>
</div>

<!-- SLIDER BAJO -->
<section class="promociones-bajas">
    <div class="promoLowSlider" id="sliderBajo">
        <button class="btn-prev" aria-label="Anterior baja">‹</button>
        <div class="inner"></div>
        <button class="btn-next" aria-label="Siguiente baja">›</button>
    </div>

    <div id="extrasBajos" class="promoLowExtras"></div>
</section>

<section class="Delivery" style="text-align:center;margin:20px 0;">
    <img src="./img/delivery.webp" alt="Delivery" loading="lazy" style="max-width:100%;height:auto;">
</section>

<?php include_once __DIR__ . "/paginas/estructura/footer.php"; ?>

</main>

<!-- Botón flotante -->
<div id="chat-button" title="Abrir chat">💬</div>

<!-- Ventana del chat -->
<div id="chat-window" role="dialog" aria-hidden="true">
    <div id="chat-header">
        <div>Asistente S'Tragos</div>
        <div style="font-size:18px;cursor:pointer" id="chat-close" aria-label="Cerrar">✖</div>
    </div>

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

<!-- SCRIPTS existentes -->
<script src="/js/boton_dark.js" defer></script>
<script src="/js/botones_carrito.js" defer></script>
<script src="/js/logeado.js" defer></script>
<script src="/js/cb.js" defer></script>

<!-- NUEVOS SCRIPTS -->
<script src="./js/sliders.js" defer></script>
<script src="./js/chat.js" defer></script>

</body>
</html>
