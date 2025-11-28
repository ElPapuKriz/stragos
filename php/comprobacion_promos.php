<?php
if (!isset($destinario)) {
    echo "<h1>Tu variable 'destinario' no está definida.</h1>";
    exit;
}

//RECOGE LA INFORMACION DE DONDE ES ENVIADO EL DESTINATARIO SI DESDE INICIO O CATALOGO

if ($destinario === 'inicio') {
    include_once __DIR__."/../catalogo_productos/catalogo_inicio.php";
} else {
    include_once __DIR__."/../catalogo_productos/catalogo_principal.php";
}

    if (!isset($destinario)) {

      echo "<h1>Tu variable 'destinarios' no esta definida.</h1>";  

    } else { // 

        // Paginación
        $perPage = 24;
        // $page puede venir de la página que incluyó este script
        $page = isset($page) ? max(1, intval($page)) : 1;
        $totalItems = is_array($cat_ini) ? count($cat_ini) : 0;
        $totalPages = max(1, (int)ceil($totalItems / $perPage));
        if ($page > $totalPages) $page = $totalPages;

        $start = ($page - 1) * $perPage;
        $slice = array_slice($cat_ini, $start, $perPage);

        // Construir HTML de productos en una variable para imprimir desde la plantilla
        $products_html = '';
        foreach($slice as $producto){
            $products_html .= '<form action="/php/datos_producto.php" method="POST">';
            $products_html .= '<div class="prom">';
            $products_html .= '<img src="' . $producto['imagen'] . '" alt="Promoción" width="200px" height="200px">';
            $products_html .= '<p>' . $producto['producto'] . '</p>';
            $products_html .= '<p class="antes_promo" name="precio_antes">S/.' . $producto['precio_antes'] . '</p> --→';
            $products_html .= '<p class="desp_promo" name="precio_desp">S/.' . $producto['precio_desp'] . '</p>';
            $products_html .= '<input type="hidden" name="producto" value="' . htmlspecialchars($producto['producto'], ENT_QUOTES) . '">';
            $products_html .= '<input type="hidden" name="precio_antes" value="' . $producto['precio_antes'] . '">';
            $products_html .= '<input type="hidden" name="precio_desp" value="' . $producto['precio_desp'] . '">';
            $products_html .= '<input type="hidden" name="ruta" value="' . $producto['imagen'] . '">';
            $products_html .= '<input type="hidden" name="id" value="' . $producto['id'] . '">';
            $products_html .= '<input type="hidden" name="destinario" value="' . $destinario . '">';
            // Conservar la página actual para volver a ella después de abrir el modal
            $products_html .= '<input type="hidden" name="page" value="' . (isset($page) ? intval($page) : 1) . '">';
            $products_html .= '<button type="submit">Compra ya</button>';
            $products_html .= '</div>';
            $products_html .= '</form>';
        }

        // Preparar HTML de paginación (se imprimirá desde la plantilla principal)
        $pagination_html = '';
        if ($totalPages > 1) {
            $pagination_html .= '<div class="pagination">';
            for ($i = 1; $i <= $totalPages; $i++) {
                $class = ($i === $page) ? 'page-button active' : 'page-button';
                $pagination_html .= '<a href="/paginas/catalogo.php?page=' . $i . '" class="' . $class . '">' . $i . '</a>';
            }
            $pagination_html .= '</div>';
        }
            

        


    }
    
    

    

?>