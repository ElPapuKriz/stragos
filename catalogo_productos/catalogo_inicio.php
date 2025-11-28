<?php
include_once __DIR__."/../bd/modelos.php";
$ruta = "/img/catalogo/";
$modelo = new modelos();
// Intentar leer los 9 "mas vendidos" desde la BD; si no hay registros, usar el fallback hardcodeado
$ids_promos = [19,26,27,25,24,23,22,21,1];
// Conexión y lectura de mas_vendidos
include_once __DIR__ . "/../bd/conexion.php";
$dbconn = new conexion();
$con = $dbconn->getConexion();
try {
    $stmt = $con->query('SELECT product_id FROM mas_vendidos ORDER BY created_at DESC LIMIT 9');
    $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if ($rows && count($rows) >= 1) {
        // Use DB ids (pad/truncate to 9)
        $ids_promos = array_slice($rows, 0, 9);
    }
} catch (Exception $e) {
    // Si algo falla, usar los ids por defecto
}

$cat_ini = $modelo->obtenerProductosPorIds($ruta, $ids_promos);

/* $cat_ini = [

    [    
        "id" => 1,
        "producto" => "SANTA JULIA - RESERVA",
        "promocion" => "SANTA JULIA - RESERVA X 750 ML x 5 Botellas",
        "precio_antes" => 250.99,
        "precio_desp" => 128.00,
        "imagen" => $ruta . "santa_julia_reserva.webp", // CONTINUAR CON ESTE MODELO
    ],
    [
        "id" => 2,
        "producto" => "ALAMBRADO - MALBEC",
        "promocion" => "ALAMBRADO - MALBEC X 750 ML x 5 Botellas",
        "precio_antes" => 126.99,
        "precio_desp" => 100.32,
                "imagen" => $ruta . "alambrado_malbec.webp",
    ],
    [   
        "id" => 3,
        "producto" => "ZUCARDI - MALBEC",
        "promocion" => "ALAMBRADO - MALBEC X 750 ML x 5 Botellas",
        "precio_antes" => 670.99,
        "precio_desp" => 295.23,
                "imagen" => $ruta . "zucardi_malbec.webp",
    ],
    [   
        "id" => 4,
        "producto" => "LEOPOLDO - RESERVA",
        "promocion" => "LEOPOLDO - RESERVA X 750 ML x 4 Botellas",
        "precio_antes" => 569.99,
        "precio_desp" => 364.79,
                "imagen" => $ruta . "leopoldo_reserva.webp",
    ],
    [
        "id" => 5,
        "producto" => "INTIPALKA - RESERVA",
        "promocion" => "INTIPALKA - RESERVA X 750 ML x 1 Botellas",
        "precio_antes" => 59.99,
        "precio_desp" => 49.79,
                "imagen" => $ruta . "intipalka_reserva.webp",
    ],
    [
        "id" => 6,
        "producto" => "SAUVIGNON - RESERVA",
        "promocion" => "SAUVIGNON - RESERVA X 750 ML x 1 Botellas",
        "precio_antes" => 59.99,
        "precio_desp" => 23.39,
                "imagen" => $ruta . "sauvignon_reserva.webp",
    ],
    [
        "id" => 7,
        "producto" => "MERLOT - RESERVA",
        "promocion" => "MERLOT - RESERVA X 750 ML x 5 Botellas",
        "precio_antes" => 36.99,
        "precio_desp" => 27.74,
                "imagen" => $ruta . "merlot_reserva.webp",
    ],
    [
        "id" => 8,
        "producto" => "SAUVIGNON BLANC - RESERVA",
        "promocion" => "SAUVIGNON BLANC - RESERVA X 750 ML x 5 Botellas",
        "precio_antes" => 270.99,
        "precio_desp" => 148.00,
                "imagen" => $ruta . "sauvignon_blanc_reserva.webp",
    ],
    
    
    
    


    

]
 */
?>

