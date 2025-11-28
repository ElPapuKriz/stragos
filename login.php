<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | S'Tragos</title>

    <link rel="stylesheet" href="./css/login.css">
    <link rel="stylesheet" href="./css/carrito_flotante.css">

    <script src="https://kit.fontawesome.com/b271d26b77.js" crossorigin="anonymous"></script>
</head>
<body>

<header></header>

<main id="main-login-background">
    <div id="login-card">

        <div id="card-header-icon">
            <img src="./img/logo/logo.webp" alt="Logo S'Tragos">
        </div>

        <h1>Iniciar Sesión</h1>

        <form action="./bd/login_handler.php" method="POST">

            <div id="input-group-user">
                <i class="fas fa-user"></i>
                <input 
                    type="text" 
                    name="user" 
                    id="user_input" 
                    placeholder="Usuario" 
                    required
                >
            </div>

            <div id="input-group-password">
                <i class="fas fa-lock"></i>
                <input 
                    type="password" 
                    name="pass" 
                    id="user_pass" 
                    placeholder="Contraseña" 
                    required
                >
                <i class="fas fa-eye" id="togglePassword"></i>
            </div>

            <a  href="../restauracion/recuperar.php" id="forgot-password-link">¿Olvidaste tu contraseña?</a>

            <button type="submit" id="submit-button">Iniciar Sesión</button>

            <p id="register-text">
                ¿No tienes una cuenta? 
                <a href="registro.php" id="register-link">Regístrate aquí</a>
            </p>

        </form>
    </div>
</main>

<?php
if (isset($_SESSION['flash_message'])) {
    $type = $_SESSION['flash_message']['type'];
    $msg = $_SESSION['flash_message']['msg'];

    echo "<div style='
        position:fixed; top:20px; right:20px; z-index:999;
        padding:15px 25px;
        background:" . ($type=='success' ? '#d4edda' : '#f8d7da') . ";
        color:" . ($type=='success' ? '#155724' : '#721c24') . ";
        border-radius:8px;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
        font-size:0.9em;
    '>$msg</div>";

    unset($_SESSION['flash_message']);
}
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById("togglePassword");
        const passwordInput = document.getElementById("user_pass");

        if (togglePassword && passwordInput) {
            
            // 1. Lógica para MOSTRAR/OCULTAR el ojo cuando se escribe/borra
            passwordInput.addEventListener("input", function() {
                if (passwordInput.value.length > 0) {
                    // Si hay texto, lo hacemos visible
                    togglePassword.style.opacity = '1';
                    togglePassword.style.pointerEvents = 'auto';
                } else {
                    // Si se borra todo, lo volvemos a ocultar
                    togglePassword.style.opacity = '0';
                    togglePassword.style.pointerEvents = 'none';
                    
                    // Aseguramos que el input vuelva a ser tipo 'password'
                    passwordInput.setAttribute('type', 'password');
                    togglePassword.classList.add('fa-eye');
                    togglePassword.classList.remove('fa-eye-slash');
                }
            });

            // 2. Lógica para alternar la visibilidad de la contraseña (al hacer clic en el ojo)
            togglePassword.addEventListener("click", function () {
                if (passwordInput.getAttribute('type') === 'password') {
                    // Oculto -> Mostrar (Ojo Abierto -> Ojo Tachado)
                    passwordInput.setAttribute('type', 'text');
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash'); // Ojo tachado (significa "ocultar")
                } else {
                    // Visible -> Ocultar (Ojo Tachado -> Ojo Abierto)
                    passwordInput.setAttribute('type', 'password');
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye'); // Ojo abierto (significa "ver")
                }
            });
        }
    });
</script>

</body>
</html>