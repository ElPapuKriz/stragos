<?php
require("../bd/conexion.php"); 
// RUTA A TU FUNCIÓN DE EMAIL: 'enviar_email.php'
require("enviar_email.php"); 

session_start();

// ---------------------------------------------------------------------------------------
// 🔴 Obtener la Conexión PDO (Instanciando tu clase)
// ---------------------------------------------------------------------------------------
try {
    $db_conn = new conexion();
    $conexion = $db_conn->getConexion(); // $conexion ahora es el objeto PDO
} catch (Exception $e) {
    // Si falla la conexión, mostramos un error genérico
    $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Error de servidor al conectar. Intenta más tarde.'];
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = isset($_POST['user']) ? trim(filter_var($_POST['user'], FILTER_SANITIZE_EMAIL)) : '';
    // Correo que tiene permisos para enviar vía SMTP de Gmail
    $correo_remitente_smtp = "a.jenifferlopez@seoane.edu.pe"; 

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Ingresa un correo electrónico válido.'];
        header('Location: recuperar.php');
        exit;
    } 

    // 1. Verificar si el correo existe en la tabla 'usuarios'
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ? LIMIT 1");
    
    if ($stmt) {
        $stmt->bindParam(1, $correo, PDO::PARAM_STR);
        $stmt->execute();
        $existe_usuario = $stmt->fetchColumn();

        // Mantenemos el mensaje genérico para seguridad, incluso si el correo no existe
        $_SESSION['flash_message'] = ['type' => 'success', 'msg' => 'Si este correo existe en nuestro sistema, te enviaremos un enlace de restablecimiento.'];

        if ($existe_usuario) {
            
            // 2. Generar token y expiración (1 hora)
            $token = bin2hex(random_bytes(32)); 
            $expiracion = date("Y-m-d H:i:s", time() + 3600); 
            
            // 3. Insertar/Reemplazar el token en 'password_resets'
            $stmt_insert = $conexion->prepare("REPLACE INTO password_resets (correo, token, expira_en) VALUES (?, ?, ?)");
            
            if ($stmt_insert) {
                $stmt_insert->bindParam(1, $correo);
                $stmt_insert->bindParam(2, $token);
                $stmt_insert->bindParam(3, $expiracion);
                $stmt_insert->execute();

                // 4. Construir y enviar el correo (Usando tu función)
                
            /*     $url_base = "http://localhost/htdocs/";  */
          $url_base = "http://stragos.gt.tc/";     
  
                $enlace_restablecimiento = $url_base . "restablecer.php?token=" . urlencode($token);
                $subject = "Restablecimiento de Contraseña S'Tragos";
                
                $html_body = "
                    <html>
                    <body style='font-family: sans-serif; line-height: 1.6;'>
                        <h2>Restablecimiento de Contraseña S'Tragos</h2>
                        <p>Hola,</p>
                        <p>Has solicitado restablecer tu contraseña. Haz clic en el siguiente botón:</p>
                        
                        <a href='" . $enlace_restablecimiento . "' 
                           style='display: inline-block; padding: 10px 20px; margin: 15px 0; 
                                  background-color: #8a1117; color: white; text-decoration: none; 
                                  border-radius: 5px; font-weight: bold;'>
                            Restablecer Contraseña
                        </a>
                        
                        <p style='color: red;'>⚠️ Este enlace caducará en 1 hora.</p>
                        <p>Si no solicitaste este cambio, ignora este correo.</p>
                        <p>Atentamente,<br>El equipo de S'Tragos</p>
                    </body>
                    </html>
                ";

                if (!enviar_email($correo_remitente_smtp, [$correo], $subject, $html_body)) {
                    // Si el envío falla (ej. error de credenciales SMTP), mostramos un mensaje de error
                    $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Error al enviar el correo. El token se generó, pero contacta a soporte.'];
                }
            } else {
                error_log('Prepare INSERT failed: ' . print_r($conexion->errorInfo(), true));
                $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Error interno al generar el token. Intenta más tarde.'];
            }
        } 
    } else {
        error_log('Prepare SELECT failed: ' . print_r($conexion->errorInfo(), true));
        $_SESSION['flash_message'] = ['type' => 'error', 'msg' => 'Error interno del sistema. Intenta más tarde.'];
    }
    
    // Redireccionamos siempre al final para mostrar el mensaje
    header('Location: recuperar.php');
    exit;
}

// ---------------------------------------------------------------------------------------
// 🔴 HTML DE LA VISTA (El mismo que tenías)
// ---------------------------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña | S'Tragos</title>

    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="./css/carrito_flotante.css">

    <script src="https://kit.fontawesome.com/b271d26b77.js" crossorigin="anonymous"></script>
</head>
<body>

<header></header>

<main id="main-login-background">
    <div id="login-card">

        <div id="card-header-icon">
            <img src="../img/logo/logo.webp" alt="Logo S'Tragos">
        </div>

        <h1>Recuperar Contraseña</h1>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">

            <div id="input-group-user">
                <i class="fas fa-envelope"></i>
                <input 
                    type="email" 
                    name="user" 
                    id="user_input" 
                    placeholder="Correo Electrónico" 
                    required
                >
            </div>

            <button type="submit" id="submit-button">Enviar Enlace de Restablecimiento</button>

            <p id="register-text">
                ¿Recuerdas tu contraseña? 
                <a href="../login.php" id="register-link">Volver al inicio de sesión</a>
            </p>

        </form>
    </div>
</main>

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