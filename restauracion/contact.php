<?php

if(!$_POST) exit;

include_once('./bd/conexion.php');

// Conexión a la base de datos
$conn = new mysqli($db_server, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    echo '<div class="error_message">Atención! Error interno del servidor. No se pudo conectar a la base de datos.</div>';
    error_log("DB Connection failed: " . $conn->connect_error);
    exit();
}

// ---------------------------------------------------------------------------------------
// 🔴 PARTE 2: FUNCIONES Y DEFINICIONES
// ---------------------------------------------------------------------------------------

// Función de verificación de correo electrónico
function isEmail($email) {
return(preg_match("/^[-_.[:alnum:]]+@((([[:alnum:]]|[[:alnum:]][[:alnum:]-]*[[:alnum:]])\.)+(ad|ae|aero|af|ag|ai|al|am|an|ao|aq|ar|arpa|as|at|au|aw|az|ba|bb|bd|be|bf|bg|bh|bi|biz|bj|bm|bn|bo|br|bs|bt|bv|bw|by|bz|ca|cc|cd|cf|cg|ch|ci|ck|cl|cm|cn|co|com|coop|cr|cs|cu|cv|cx|cy|cz|de|dj|dk|dm|do|dz|ec|edu|ee|eg|eh|er|es|et|eu|fi|fj|fk|fm|fo|fr|ga|gb|gd|ge|gf|gh|gi|gl|gm|gn|gov|gp|gq|gr|gs|gt|gu|gw|gy|hk|hm|hn|hr|ht|hu|id|ie|il|in|info|int|io|iq|ir|is|it|jm|jo|jp|ke|kg|kh|ki|km|kn|kp|kr|kw|ky|kz|la|lb|lc|li|lk|lr|ls|lt|lu|lv|ly|ma|mc|md|me|mg|mh|mil|mk|ml|mm|mn|mo|mp|mq|mr|ms|mt|mu|museum|mv|mw|mx|my|mz|na|name|nc|ne|net|nf|ng|ni|nl|no|np|nr|nt|nu|nz|om|org|pa|pe|pf|pg|ph|pk|pl|pm|pn|pr|pro|ps|pt|pw|py|qa|re|ro|ru|rw|sa|sb|sc|sd|se|sg|sh|si|sj|sk|sl|sm|sn|so|sr|st|su|sv|sy|sz|tc|td|tf|tg|th|tj|tk|tm|tn|to|tp|tr|tt|tv|tw|tz|ua|ug|uk|um|us|uy|uz|va|vc|ve|vg|vi|vn|vu|wf|ws|ye|yt|yu|za|zm|zw)$|(([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5])\.){3}([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5]))$/i",$email));
}

if (!defined("PHP_EOL")) define("PHP_EOL", "\r\n");


// ---------------------------------------------------------------------------------------
// 🔴 PARTE 3: RECOLECCIÓN Y SANEAMIENTO DE DATOS POST
// ---------------------------------------------------------------------------------------

// Uso de htmlspecialchars() y el operador ?? para prevenir errores y XSS.
$position_post = htmlspecialchars($_POST['position_post'] ?? '', ENT_QUOTES, 'UTF-8'); 
$first_name = htmlspecialchars($_POST['first_name'] ?? '', ENT_QUOTES, 'UTF-8');
$last_name  = htmlspecialchars($_POST['last_name'] ?? '', ENT_QUOTES, 'UTF-8');
$email     = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
$comments       = htmlspecialchars($_POST['comments'] ?? '', ENT_QUOTES, 'UTF-8');

// Variables para la tabla 'usuarios'
// ⚠️ ASUME que el formulario envía estos campos
$contrasena     = $_POST['contrasena'] ?? null; // No sanear la contraseña (se hashea después)
$celular        = htmlspecialchars($_POST['celular'] ?? $_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8');
$nombre_usuario = htmlspecialchars($_POST['usuario'] ?? ($first_name . $last_name), ENT_QUOTES, 'UTF-8'); 

// Variables opcionales para el cuerpo del email
$select_service = htmlspecialchars($_POST['select_service'] ?? '', ENT_QUOTES, 'UTF-8');
$select_price   = htmlspecialchars($_POST['select_price'] ?? '', ENT_QUOTES, 'UTF-8');
$phone          = htmlspecialchars($_POST['phone'] ?? $celular, ENT_QUOTES, 'UTF-8');


// ---------------------------------------------------------------------------------------
// 🔴 PARTE 4: VALIDACIONES
// ---------------------------------------------------------------------------------------

if(trim($first_name) == '') {
 echo '<div class="error_message">Attention! You must enter your name.</div>';
 exit();
} else if(trim($email) == '') {
 echo '<div class="error_message">Attention! Please enter a valid email address.</div>';
 exit();
} else if(!isEmail($email)) {
 echo '<div class="error_message">Attention! You have enter an invalid e-mail address, try again.</div>';
 exit();
}
// VALIDACIÓN ADICIONAL PARA EL REGISTRO
if(empty($contrasena)) {
    echo '<div class="error_message">Attention! Please enter a password.</div>';
    exit();
}
if(empty($celular)) {
    echo '<div class="error_message">Attention! Please enter your phone number.</div>';
    exit();
}

if(trim($comments) == '') {
 echo '<div class="error_message">Attention! Please enter your message.</div>';
 exit();
}

// get_magic_quotes_gpc está obsoleto y se elimina en PHP 7.4. Se recomienda no usarlo.
// if(get_magic_quotes_gpc()) {
//     $comments = stripslashes($comments);
// }


// ---------------------------------------------------------------------------------------
// 🔴 PARTE 5: INSERCIÓN DE DATOS EN LA TABLA 'usuarios'
// ---------------------------------------------------------------------------------------

$db_insert_ok = false;
$contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT); // Hasheamos la contraseña

if (!$conn->connect_error) {
    // Columnas de tu tabla: usuario, nombres, apellidos, correo, contraseña, celular
    $sql = "INSERT INTO usuarios (usuario, nombres, apellidos, correo, contraseña, celular) VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssss", 
            $nombre_usuario, 
            $first_name, 
            $last_name, 
            $email, 
            $contrasena_hash, // Usamos el hash
            $celular
        );
        
        if ($stmt->execute()) {
            $db_insert_ok = true;
        } else {
             // Error de BD (p. ej., usuario/correo duplicado)
             error_log("Error executing statement: " . $stmt->error);
             echo '<div class="error_message">Error de BD: El correo o usuario ya existe.</div>';
             exit();
        }
        $stmt->close();
    } else {
        error_log("Error preparing statement: " . $conn->error);
    }
}


// ---------------------------------------------------------------------------------------
// 🔴 PARTE 6: CONFIGURACIÓN Y ENVÍO DE EMAIL
// ---------------------------------------------------------------------------------------

// Dirección de correo electrónico de destino
$address = "example@yourdomain.com"; // ¡CAMBIA ESTO!


$e_subject = 'You\'ve been contacted by ' . $first_name . '.';

// Cuerpo del correo
$e_body = "You have been contacted by $first_name. $first_name selected service of $select_service, their additional message is as follows. Customer max budge is $select_price, for this project." . PHP_EOL . PHP_EOL;
$e_content = "\"$comments\"" . PHP_EOL . PHP_EOL;
$e_reply = "You can contact $first_name via email, $email or via phone $phone";

$msg = wordwrap( $e_body . $e_content . $e_reply, 70 );

$headers = "From: $email" . PHP_EOL;
$headers .= "Reply-To: $email" . PHP_EOL;
$headers .= "MIME-Version: 1.0" . PHP_EOL;
$headers .= "Content-type: text/plain; charset=utf-8" . PHP_EOL;
$headers .= "Content-Transfer-Encoding: quoted-printable" . PHP_EOL;

if(mail($address, $e_subject, $msg, $headers)) {

 echo "<fieldset>";
 echo "<div id='success_page'>";
 echo "<h1>Email Sent Successfully.</h1>";
 if ($db_insert_ok) {
     echo "<p>Thank you <strong>$first_name</strong>, you have been **successfully registered** in the database.</p>";
} else {
     echo "<p>Thank you <strong>$first_name</strong>, your message has been submitted to us, but there was an issue with the database registration.</p>";
 }
 echo "</div>";
 echo "</fieldset>";

} else {

 echo 'ERROR! There was an issue sending the email.';

}

// Cierre de la conexión a la base de datos
if (!$conn->connect_error) {
    $conn->close();
}

?>