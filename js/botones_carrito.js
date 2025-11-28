let cantidad = document.getElementById('cantidad');
let cantidad_real = parseInt(cantidad.textContent);
let input = document.getElementById('num_compra');


function Sumar(){


cantidad_real>=10?'':cantidad_real++;
input.value = cantidad_real;

cantidad.textContent = cantidad_real;


}

function Restar(){

cantidad_real>1?cantidad_real--:'';
input.value = cantidad_real;
cantidad.textContent = cantidad_real;

}
 
// Actualizar el subtotal al cargar la página
