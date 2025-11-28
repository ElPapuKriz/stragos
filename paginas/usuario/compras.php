<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Historial de Compras</title>
    <link rel="stylesheet" href="../../css/usuario/compras.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>

<header>
    </header>
    
<main> 
    <div class="botones">
        <a href="/index.php"><button type="button">Inicio</button></a>
        <a href="/paginas/catalogo.php"><button type="button">Catálogo</button></a>
    </div>

    <div class="logo-perfil-flotante">
        <img src="/img/logo/logo.webp" alt="Logo de S'Tragos" />
    </div>

    <div class="contenedor-historial">

        <h3>Tu Historial de Compras</h3>

        <div class="compras-grid-container">
            <?php
            include '../../bd/compritas.php';
            ?>
        </div>
        
    </div>
</main>

<?php include_once "./../estructura/footer.php"; ?>


<div id="confirmHistorialModal" class="modal-backdrop">
    <div class="custom-alert">
        <p>¿Estás seguro de que deseas vaciar tu historial de compras?</p>
        <p style="font-size: 0.9em; color: #ccc; margin-top: -15px;">¡Esta acción no se puede deshacer!</p>
        <div class="alert-buttons">
            <button type="button" id="alert-historial-accept-btn">Sí, Vaciar</button>
            <button type="button" id="alert-historial-cancel-btn">Cancelar</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Scripts de historial si son necesarios.
    });
</script>
</body>
</html>