<?php

function com_Cont($contraseña){

    $numeros = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "0"];
    $mayusculas = ["A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z"];

    $numeros_valida = false;
    $mayusculas_valida = false;

    if (strlen($contraseña) >= 8) {
        
       for ($i=0; $i < strlen($contraseña); $i++) { 
    
        if (in_array($contraseña[$i], $numeros)) {
        $numeros_valida = true;
            }

        if (in_array($contraseña[$i], $mayusculas)) {
        $mayusculas_valida = true;
            }

        }
    }

    if ($numeros_valida && $mayusculas_valida){
        return true;
    }else{
        return false;
    }
    
}


?>