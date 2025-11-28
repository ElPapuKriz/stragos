<?php
// restablecer.php
require("../bd/conexion.php"); 
require("enviar_email.php"); 
session_start();

// ---------------------------------------------------------------------------------------
// 🔴 Obtener la Conexión PDO (Instanciando tu clase)
// ---------------------------------------------------------------------------------------
try {
    $db_conn = new conexion();
    $conexion = $db_conn->getConexion(); // $conexion ahora es el objeto PDO
} catch (Exception $e) {
    // Si la conexión falla, redirige al login con un error flash
    $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Error de servidor. Intenta más tarde.'];
    header('Location: login.php');
    exit;
}

// ---------------------------------------------------------------------------------------
// 🔴 LÓGICA DE VALIDACIÓN Y RESTABLECIMIENTO
// ---------------------------------------------------------------------------------------

$mostrar_formulario = false;
$token = $_GET['token'] ?? null;
$error_msg = '';
$user_email = '';

// --- FASE 1: VALIDACIÓN DEL TOKEN (GET) ---
if ($token && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conexion->prepare("SELECT correo, expira_en FROM password_resets WHERE token = ?");
    $stmt->bindParam(1, $token);
    $stmt->execute();
    $reset_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($reset_data) {
        $expiracion = strtotime($reset_data['expira_en']);
        $ahora = time();
        $user_email = $reset_data['correo'];
        
        if ($expiracion > $ahora) {
            $mostrar_formulario = true; 
        } else {
            $error_msg = 'El enlace de restablecimiento ha expirado.';
        }
    } else {
        $error_msg = 'Token inválido. El enlace ya fue usado o no es correcto.';
    }
} 

// --- FASE 2: PROCESAMIENTO DE LA NUEVA CONTRASEÑA (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $token_post = $_POST['token'] ?? null;
    $nueva_pass = $_POST['pass'] ?? '';
    $nueva_pass_confirm = $_POST['pass_confirm'] ?? '';

    // Revalidar el token antes de actualizar y OBTENER el correo
    $stmt = $conexion->prepare("SELECT correo FROM password_resets WHERE token = ? AND expira_en > NOW()");
    $stmt->bindParam(1, $token_post);
    $stmt->execute();
    $reset_data_post = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Si el token es válido, guardamos el correo para que se muestre.
    if ($reset_data_post) {
        $user_email = $reset_data_post['correo'];
    }
    
    $msg_flash = null; 
    $token = $token_post; 
    
    if (!$reset_data_post) {
        $msg_flash = 'Error de seguridad o el enlace ha expirado. Por favor, solicita uno nuevo.';
        $_SESSION['flash_message'] = ['type' => 'error', 'msg' => $msg_flash];
        header('Location: recuperar.php');
        exit;
    } 
    
    if (empty($nueva_pass) || empty($nueva_pass_confirm)) {
        $msg_flash = 'Debes completar ambos campos de contraseña.';
    } elseif ($nueva_pass !== $nueva_pass_confirm) {
        $msg_flash = 'Las contraseñas no coinciden. Inténtalo de nuevo.';
    } 
    // Comprobación de requisitos final en el servidor
    elseif (!preg_match('/^(?=.*\d)(?=.*[A-Z]).{8,}$/', $nueva_pass)) { 
          $msg_flash = 'La contraseña debe tener al menos 8 caracteres, incluyendo números y letras mayúsculas.';
    }
    
    // Si hay un error de validación, lo guardamos en la sesión y redirigimos (para mostrar la alerta)
    if (isset($msg_flash)) {
        $_SESSION['flash_message'] = ['type' => 'error', 'msg' => $msg_flash];
        header("Location: restablecer.php?token=" . urlencode($token_post));
        exit;
    }
    
    // Si no hay errores (Proceso de actualización)
    $email_final = $user_email; 
    $hash_pass = password_hash($nueva_pass, PASSWORD_DEFAULT);

    try {
        $conexion->beginTransaction();

        $stmt_update = $conexion->prepare("UPDATE usuarios SET contraseña = ? WHERE correo = ?");
        $stmt_update->bindParam(1, $hash_pass);
        $stmt_update->bindParam(2, $email_final);
        $stmt_update->execute();

        $stmt_delete = $conexion->prepare("DELETE FROM password_resets WHERE token = ?");
        $stmt_delete->bindParam(1, $token_post);
        $stmt_delete->execute();

        $conexion->commit();

        $_SESSION['flash_message'] = ['type' => 'success', 'msg' => '¡Contraseña restablecida con éxito! Ya puedes iniciar sesión.'];
        header('Location: login.php');
        exit;

    } catch (Exception $e) {
        $conexion->rollBack();
        error_log('Error en transacción de restablecimiento: ' . $e->getMessage());
        $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Error interno al actualizar la contraseña.'];
        header('Location: login.php');
        exit;
    }
}

// ---------------------------------------------------------------------------------------
// 🔴 HTML DE LA VISTA
// ---------------------------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña | S'Tragos</title>

    <link rel="stylesheet" href="./css/restablecer.css">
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

        <h1><?php echo $mostrar_formulario ? 'Nueva Contraseña' : 'Restablecer'; ?></h1>

        <?php 
        if (!empty($error_msg)): 
        ?>
            <p style="color: #8a1117; font-weight: bold; margin-bottom: 20px;"><?php echo htmlspecialchars($error_msg); ?></p>
            
            <p id="register-text">
                <a href="recuperar.php" id="register-link">Solicitar un nuevo enlace</a>
            </p>
            
            <p id="register-text">
                <a href="login.php" id="register-link">Volver al inicio de sesión</a>
            </p>
        <?php endif; ?>

        <?php if ($mostrar_formulario): ?>
            
            <p id="card-description">Establece tu nueva contraseña para el correo (<?php echo htmlspecialchars($user_email); ?>)</p>
            
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
                
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <div id="input-group-password-new" class="input-group-custom"> <i class="fas fa-lock"></i>
    <input 
        type="password" 
        name="pass" 
        id="user_pass_new" 
        placeholder="Nueva Contraseña" 
        required
    >
    <i class="fas fa-eye" id="togglePasswordNew"></i> </div>
                
                <div id="input-group-password-confirm" class="input-group-custom">
                    <i class="fas fa-lock"></i>
                    <input 
                        type="password" 
                        name="pass_confirm" 
                        id="user_pass_confirm" 
                        placeholder="Confirmar Contraseña" 
                        required
                    >
                </div>
                
                <button type="submit" id="submit-button">Guardar Nueva Contraseña</button>
                
                <p id="register-text">
                    <a href="login.php" id="register-link">Volver al inicio de sesión</a>
                </p>
            </form>

        <?php endif; ?>
        
        <?php if (!$mostrar_formulario && empty($error_msg)): ?>
            <p id="card-description">Por favor, usa el enlace que te enviamos a tu correo electrónico para restablecer tu contraseña.</p>
            
            <p id="register-text">
                <a href="recuperar.php" id="register-link">Volver a solicitar enlace</a>
            </p>
            
            <p id="register-text">
                <a href="login.php" id="register-link">Volver al inicio de sesión</a>
            </p>
        <?php endif; ?>

    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Elementos del Formulario de Restablecimiento ---
        const togglePasswordNew = document.getElementById("togglePasswordNew");
        const passwordInputNew = document.getElementById("user_pass_new"); 
        const passwordConfirm = document.getElementById("user_pass_confirm"); 
        
        // El código de validación de formato (validarPassword) ha sido eliminado para simplificar,
        // ya que la validación se realiza en el servidor (PHP).

        // --- Lógica del Ojo (Mostrar/Ocultar Contraseña) ---
        if (togglePasswordNew && passwordInputNew && passwordConfirm) {
            
            // Lógica para alternar la visibilidad de la contraseña (al hacer clic en el ojo)
            togglePasswordNew.addEventListener("click", function () {
                const type = passwordInputNew.getAttribute('type') === 'password' ? 'text' : 'password';
                
                passwordInputNew.setAttribute('type', type);
                passwordConfirm.setAttribute('type', type); // Aplica a la confirmación también

                if (type === 'password') {
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
                } else {
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                }
            });

            // Lógica para MOSTRAR/OCULTAR el ojo
            const checkEyeVisibility = () => {
                if (passwordInputNew.value.length > 0) {
                    togglePasswordNew.style.opacity = '1';
                    togglePasswordNew.style.pointerEvents = 'auto';
                } else {
                    togglePasswordNew.style.opacity = '0';
                    togglePasswordNew.style.pointerEvents = 'none';
                    // Reseteamos el input al borrar todo
                    if (passwordInputNew.getAttribute('type') === 'text') {
                        passwordInputNew.setAttribute('type', 'password');
                        passwordConfirm.setAttribute('type', 'password');
                        togglePasswordNew.classList.remove('fa-eye-slash');
                        togglePasswordNew.classList.add('fa-eye');
                    }
                }
            };

            passwordInputNew.addEventListener("input", checkEyeVisibility);
            checkEyeVisibility(); // Ejecutar al inicio para manejar valores precargados
        }
    });
</script>

<?php
// Mostrar el mensaje flash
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
</body>
</html>