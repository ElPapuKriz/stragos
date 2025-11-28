<?php



if (isset($_SESSION['compra_inicio'])) {
    $name = $_SESSION['compra_inicio']['promo'];
    $price_before = $_SESSION['compra_inicio']['antes'];
    $price_after = $_SESSION['compra_inicio']['desp'];
    $ruta = $_SESSION['compra_inicio']['ruta'];
    $id = $_SESSION['compra_inicio']['id'] ?? '';
    $detinario = $_SESSION['compra_inicio']['destinario'] ?? '';
    

    echo "
    <div class='compra_inicio'>
    <form action='/php/Inicio/carrito/aumento_carrito.php' method='POST'>
        <div class='contenido'>
            <img src='$ruta' alt='Imagen de la promoción' class='promo-img'> 
            <input type='hidden' name='ruta' value='$ruta'>
            <input type='hidden' name='destinario' value='$detinario'>
            
            
            <div class='texto'>
                <p class='nombre'>$name</p>
                <input type='hidden' name='nombre' value='$name'>

                <p class='precio-anterior'><del>S/ $price_before</del></p>
                <input type='hidden' name='precio_antes' value='$price_before'>

                <p class='precio-actual'><strong>S/ $price_after</strong></p>
                <input type='hidden' name='precio_despues' value='$price_after'>
                <input type='hidden' name='id' value='$id'>

                <button type='button' class='sumar' id='sumar' onclick='Sumar()'>+</button>
                <span class='cantidad' id='cantidad'>1</span>
                <input type='hidden' name='num_compra' id='num_compra' value='1'>
                <button type='button' class='restar' id='restar' onclick='Restar()'>-</button>
                
            </div>   
            <div class='compra'>
                <button type='button' class='carrito' id='btnAnadir'>Añadir</button>
                </form>
            </div>
            <script>
                (function(){
                    var btn = document.getElementById('btnAnadir');
                    if(!btn) return;
                    btn.addEventListener('click', function(e){
                        e.preventDefault();
                        var form = btn.closest('form');
                        if(!form) return;
                        var fd = new FormData(form);
                        fetch(form.action, { method: 'POST', body: fd, credentials: 'same-origin' })
                        .then(function(response){
                            return response.json();
                        })
                        .then(function(data){
                            if(data && data.success){
                                // Actualizar contador en el encabezado si existe
                                try{
                                    var contador = document.querySelector('.num_compra');
                                    if(contador && typeof data.num_com !== 'undefined'){
                                        contador.textContent = data.num_com;
                                    }
                                    var modal = btn.closest('.compra_inicio');
                                    if(modal) modal.style.display = 'none';
                                    alert('Producto agregado al carrito');
                                }catch(err){
                                    console.error(err);
                                }
                            } else {
                                // Mostrar mensaje de error (stock u otro)
                                var msg = (data && data.message) ? data.message : 'No se pudo añadir el producto al carrito';
                                alert(msg);
                            }
                        })
                        .catch(function(err){
                            console.error('Error añadiendo al carrito:', err);
                            alert('Ocurrió un error al añadir el producto.');
                        });
                    });
                })();
            </script>
        </div>

        <div class='boton-cerrar'>
            <button onclick=\"this.closest('.compra_inicio').style.display='none'\">Cerrar</button>
        </div>
    </div>";


    unset($_SESSION['compra_inicio']); // Destruir solo esa variable
}
?>