<?php
//Este es el header principal que se incluye por el momento en index y catalogo
//La funcion getHeader recibe un parametro que indica en que pagina se encuentra el usuario
function getHeader($ubicacion){

    echo '<header>

        <div class="perfil">
                <div class="perfil-btn" onclick="toggleMenu()">
                    <img src="/img/logo/logo.webp" alt="Logo" height="50" width="50" />
                    <span>';
                     echo isset($_SESSION["nombres"]) ? htmlspecialchars($_SESSION["nombres"]) : "Invitado";
                    echo '</span>
                    <i class="ri-arrow-drop-down-line icon" id="arrow"></i>
                </div>';

                if(!isset($_SESSION["user"])) {
                    // Si no hay sesión iniciada, redirigir al usuario a la página de inicio de sesión
                    echo '
                        <ul class="perfil-menu" id="menu">
                            <li><a href="/login.php">Iniciar Sesión</a></li>
                        </ul>';
                } else {
                    // Si hay sesión iniciada, mostrar el menú de usuario
                    echo '
                <ul class="perfil-menu" id="menu">
                <li><a href="/paginas/usuario/perfil.php">Perfil</a></li>
                <li><a href="/paginas/usuario/compras.php">Compras</a></li>
                <li><a href="/bd/cerrar_sesion.php">Cerrar Sesión</a></li>
                </ul>';
                }
                
                
               
                if($ubicacion=="inicio"){
                    $nombre_ubi="Catálogo";
                    $direccion="./paginas/catalogo.php";
                }
                elseif($ubicacion=="catalogo"){
                    $nombre_ubi="Inicio";
                    $direccion="./../index.php";
                }
                elseif($ubicacion=="administrador"){
                    $nombre_ubi="Inicio";
                    $direccion="./../index.php";
                }
                else {
                    $nombre_ubi="Inicio";
                    $direccion="./../index.php";
                }
        
                echo '</div>
                
                <!-- <img src="./img/logo/logo.webp" alt="Logo" height="100px" width="100px"> -->
                <input type="text" name="buscador" placeholder="¿Que bebida buscas?">
                <a href='.$direccion.'>
                <button type="button">'.$nombre_ubi.'</button>
                </a>';
                
                // Mostrar botón Panel si el usuario es administrador
                if(isset($_SESSION['prioridad']) && $_SESSION['prioridad'] === 'admin') {
                    echo '<a href="/paginas/administrador.php">
                    <button type="button" style="background-color: white; color: #8B0000; border: 2px solid #8B0000; font-weight: bold;">Panel</button>
                    </a>';
                }
                
                echo '<button type="button" onclick="toggleDarkMode()"><i class="fa-regular fa-moon fa-sun"></i></button>
                
        
    </header>';

}


?>