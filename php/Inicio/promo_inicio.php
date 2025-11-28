<?php

    include "./catalogo_productos/catalogo_inicio.php";
  
    // AUTOMATIZANDO LAS PROMOS DE INICIO CON UN GLOB(),ARRAY_MERGE() Y FILE_EXISTS()
    //LO QUE HACE GLOB ES BUSCAR LAS IMAGENES EN LA RUTA INDICADA
    $imagenes = array_merge(
    glob("./img/Inicio/*.webp")
    );

        if($imagenes){

            foreach($imagenes as $i => $img){

                if (file_exists($img)) {
                //a
                echo '<form action="./php/Inicio/comprar_inicio.php" method="POST">
                    <div class="prom">';
                    echo '<img src="'.$cat_ini[$i]['imagen'].'" alt="Promoción" width="200px" height="200px">';
                    echo '<p>'.$cat_ini[$i]["promocion"].'</p>';
                    echo '<p class="antes_promo" name="precio_antes">S/.'.$cat_ini[$i]["precio_antes"].'</p> --→    
                    <p class="desp_promo" name="precio_desp">S/.'.$cat_ini[$i]["precio_desp"].'</p>';
                    echo '<input type="hidden" name="promocion" value="'.$cat_ini[$i]["promocion"].'">';
                    echo '<input type="hidden" name="precio_antes" value="'.$cat_ini[$i]["precio_antes"].'">';
                    echo '<input type="hidden" name="precio_desp" value="'.$cat_ini[$i]["precio_desp"].'">';
                    echo '<input type="hidden" name="ruta" value="'.$cat_ini[$i]["imagen"].'">';
                    echo '<input type="hidden" name="id" value="'.$cat_ini[$i]["id"].'">';

                    echo ' 
                    <button type="submit">Compra ya</button>
                    </div>
                    </form>';
                }else{"Tus imagenes estan en otra ruta.";}
            }
            

        }else{"TUS IMAGENES NO EXISTEN.";}

    

?>