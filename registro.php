<?php
// Inicia la sesión para poder usar $_SESSION y mostrar el flash message
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario | S'Tragos</title>
    <link rel="stylesheet" href="./css/registro.css"> 
    <link rel="stylesheet" href="./css/carrito_flotante.css">
    <script src="https://kit.fontawesome.com/b271d26b77.js" crossorigin="anonymous"></script>
</head>
<body>
    <header>
        </header>
    
    <main id="main-registro-background">
        
        <section id="register-section">
            
            <div id="card-header-icon">
                <img src="./img/logo/logo.webp" alt="Logo S'Tragos">
            </div>
            <div id="register-form-container">
                
                <h1 style="text-align: center;">Registro de nueva cuenta</h1>
                
<form action="./bd/filtrar_datos.php" method="POST" >
                    <div id="input-group-usuario">
                        <label for="usuario">Usuario:</label>
                        <div id="input-container-usuario">
                            <i class="fas fa-user-circle"></i>
                            <input type="text" name="usuario" id="usuario" required
                                pattern="(?=.{8,}$)(?=.*[A-Z])[A-Za-z0-9]+"
                                title="Mínimo 8 caracteres y al menos una mayúscula. Solo letras y números.">
                        </div>
                    </div>

                    <div id="input-group-nombres">
                        <label for="nombres">Nombres:</label>
                        <div id="input-container-nombres">
                            <i class="fas fa-file-signature"></i>
                            <input type="text" name="nombres" id="nombres" required
                                pattern="^[A-Za-zÀ-ÿ\s]+$"
                                title="Solo letras y espacios.">
                        </div>
                    </div>

                    <div id="input-group-apellidos">
                        <label for="apellidos">Apellidos:</label>
                        <div id="input-container-apellidos">
                            <i class="fas fa-file-signature"></i>
                            <input type="text" name="apellidos" id="apellidos" required
                                pattern="^[A-Za-zÀ-ÿ\s]+$"
                                title="Solo letras y espacios.">
                        </div>
                    </div>

                    <div id="input-group-correo">
                        <label for="correo">Correo:</label>
                        <div id="input-container-correo">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="correo" id="correo" required
                                title="Debe ser un correo válido con @">
                        </div>
                    </div>

                    <div id="input-group-pass">
                        <label for="password">Contraseña:</label>
                        <div id="input-container-password">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" id="password" required>
                            <i class="fas fa-eye" id="togglePasswordRegistro"></i>
                        </div>
                    </div>

                    <div id="input-group-celular">
                        <label for="celular">Nro Celular:</label>
                        <div id="input-container-celular">
                            <i class="fas fa-mobile-alt"></i>
                            <input type="tel" name="celular" id="celular" required
                                pattern="[0-9]*"
                                maxlength="9" minlength="9"
                                inputmode="numeric"
                                title="Debe tener exactamente 9 dígitos numéricos.">
                        </div>
                    </div>
                    
                    <label for="remember-register" style="justify-content: start; font-weight: normal; margin-top: 5px;">
                        <input type="checkbox" id="remember-register" name="remember" style="width: auto; margin-right: 5px;"> Recordar
                    </label>

                    <div id="register-button-wrap" style="margin-top: 15px;">
                        <button type="submit">Registrar</button>
                    </div>

                </form>

                <p id="login-link-register">
                    ¿Ya tienes una cuenta? <a href="login.php">Iniciar Sesión</a>
                </p>
            </div>
        </section>
        
    </main>
    
    <?php
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_message']['type'];
        $msg = $_SESSION['flash_message']['msg'];
        echo "<div id='flash-message-style' style='
        position:fixed; top:20px; right:calc(50% - 150px); z-index:999; 
        padding:30px; background:" . ($type=='success'?'#d4edda':'#f8d7da') . "; 
        color:" . ($type=='success'?'#155724':'#721c24') . "; 
        border-radius:5px;box-shadow:0 2px 8px rgba(0,0,0,0.9);'>$msg</div>";
        unset($_SESSION['flash_message']);
    }
    ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById("togglePasswordRegistro");
        const passwordInput = document.getElementById("password");
        const passwordContainer = document.getElementById("input-group-pass"); // Contenedor del grupo

        // 1. Agregar un contenedor para el mensaje de error de formato (si no existe)
        let errorDiv = document.createElement('div');
        errorDiv.id = 'password-error-message';
        errorDiv.style.color = '#8a1117'; // Color Guinda
        errorDiv.style.fontSize = '0.85em';
        errorDiv.style.marginTop = '5px';
        errorDiv.style.gridColumn = '1 / 3'; // Ocupa todo el ancho si está en el grid
        errorDiv.style.display = 'none'; // Oculto por defecto
        
        // Insertar el mensaje debajo del grupo de input
        passwordContainer.parentNode.insertBefore(errorDiv, passwordContainer.nextSibling);

        // --- Lógica de Validar Formato de Contraseña ---
        function validarPassword() {
            // Requisitos:
            // 1. Al menos 8 caracteres (.{8,})
            // 2. Al menos un número (?=.*\d)
            // 3. Al menos una letra mayúscula (?=.*[A-Z])
            const passwordRegex = /^(?=.*\d)(?=.*[A-Z]).{8,}$/; 
            const value = passwordInput.value;

            if (value.length === 0) {
                // Si está vacío, ocultar el error. HTML required lo manejará al final.
                errorDiv.style.display = 'none';
                passwordInput.setCustomValidity(""); // Campo válido para JS/HTML5
                return true;
            }

            if (passwordRegex.test(value)) {
                // Formato Correcto
                errorDiv.style.display = 'none';
                passwordInput.setCustomValidity(""); // Campo válido para JS/HTML5
                return true;
            } else {
                // Formato Incorrecto
                errorDiv.textContent = 'La contraseña debe tener al menos 8 caracteres, incluyendo números y letras mayúsculas.';
                errorDiv.style.display = 'block';
                // Usamos setCustomValidity para que el navegador detenga el envío si es inválido
                passwordInput.setCustomValidity("La contraseña no cumple con los requisitos de formato.");
                return false;
            }
        }

        // Ejecutar la validación cada vez que se teclea
        passwordInput.addEventListener("input", validarPassword);
        
        // Ejecutar la validación al desenfocar (por si el usuario lo copió)
        passwordInput.addEventListener("blur", validarPassword);


        // --- Lógica del Ojo (Mostrar/Ocultar Contraseña) ---
        if (togglePassword && passwordInput) {
            
            // Lógica para MOSTRAR/OCULTAR el ojo cuando se escribe/borra
            passwordInput.addEventListener("input", function() {
                if (passwordInput.value.length > 0) {
                    togglePassword.style.opacity = '1';
                    togglePassword.style.pointerEvents = 'auto';
                } else {
                    togglePassword.style.opacity = '0';
                    togglePassword.style.pointerEvents = 'none';
                    
                    // Reseteamos el input al borrar todo
                    passwordInput.setAttribute('type', 'password');
                    togglePassword.classList.add('fa-eye');
                    togglePassword.classList.remove('fa-eye-slash');
                }
            });

            // Lógica para alternar la visibilidad de la contraseña (al hacer clic en el ojo)
            togglePassword.addEventListener("click", function () {
                if (passwordInput.getAttribute('type') === 'password') {
                    // Oculto -> Mostrar
                    passwordInput.setAttribute('type', 'text');
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                } else {
                    // Visible -> Ocultar
                    passwordInput.setAttribute('type', 'password');
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
                }
            });
        }
    });
</script>
</body>
</html>