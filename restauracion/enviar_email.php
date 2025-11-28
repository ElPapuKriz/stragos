<?php
// enviar_email.php (Archivo de Utilidad para PHPMailer)

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 🚨 RUTA: Verifica que esta ruta a PHPMailer sea correcta
require '../vendor/autoload.php'; 

// La función ahora acepta el asunto como parámetro y devuelve un booleano (true/false)
function enviar_email($from, $correos, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // --- Configuración del servidor SMTP de Gmail ---
        $mail->isSMTP();
        $mail->Host      = 'smtp.gmail.com';
        $mail->SMTPAuth  = true;
        // 🚨 CAMBIA ESTO por tu correo y contraseña de aplicación real
        $mail->Username  = $from;
        $mail->Password  = 'xmtk aazc pbjr vtzm'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port      = 587;
        
        // --- Configuración del Correo ---
        $mail->setFrom($from, 'Soporte S\'Tragos');
        
        foreach ($correos as $correo) {
            if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $mail->addAddress($correo);
            }
        }

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = 'Hola, por favor usa un cliente de correo compatible con HTML para ver este mensaje.';

        $mail->send();
        
        // Si se envía con éxito, devolvemos true
        return true; 
    } catch (Exception $e) {
        // Registra el error interno en el servidor (no lo muestres al usuario final)
        error_log("PHPMailer Error: El correo a {$correos[0]} falló. {$mail->ErrorInfo}");
        // Devolvemos false si falla el envío
        return false;
    }
}
?>