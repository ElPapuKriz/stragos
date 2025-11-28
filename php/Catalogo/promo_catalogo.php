<?php

    
include_once '../catalogo_productos/catalogo_principal.php';

    $imagenes = array_merge(
        glob("../img/catalogo/*.webp")
    );

    if ($imagenes){

        foreach ($imagenes as $i => $img) {
            if (file_exists($img)) {
                
                echo '<div class="prom">';
                echo '<img src="'.$cat_ini[$i]['imagen'].'" alt="Promoción" width="200px" height="200px">';
                echo '<p>'.$cat_ini[$i]["promocion"].'</p>';
                echo '<p class="antes_promo">'.$cat_ini[$i]["precio_antes"].'</p> →→ <p class="desp_promo">'.$cat_ini[$i]["precio_desp"].'</p>';
                echo ' <form action="" method="POST">
                    <button type="button">Comprar ya</button>
                    </div>
                    </form>';
            }
        }
       
    }
 


    
?>