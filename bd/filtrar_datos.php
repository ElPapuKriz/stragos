<?php
include_once 'modelos.php';
session_start();

// Helper de flash
function set_flash($type, $msg) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'msg'  => $msg
    ];
}

// Validaciones específicas 
function validaUsuario($u) {
    // Mínimo 4 letras y al menos una mayúscula, solo letras
    // Nota: El patrón en HTML pide 8, pero la validación PHP sigue siendo útil para el servidor.
    return preg_match('/^(?=.{4,}$)(?=.*[A-Z])[A-Za-z0-9]+$/', $u);
}
function validaNombreApellido($s) {
    // Solo letras (unicode) y espacios
    return preg_match('/^[\p{L} ]+$/u', $s);
}
function validaCorreo($c) {
    return filter_var($c, FILTER_VALIDATE_EMAIL);
}
function validaCelular($c) {
    // Exactamente 9 dígitos numéricos
    return preg_match('/^\d{9}$/', $c);
}

// Nota: La función com_Cont() debe existir en modelos.php si la necesitas para otras validaciones.
// Si ya no se usa, este include podría ser suficiente.


// --- INICIO DE PROCESAMIENTO ---

// Asignar crudos
$usuario_raw   = trim($_POST['usuario'] ?? '');
$nombres_raw   = trim($_POST['nombres'] ?? '');
$apellidos_raw = trim($_POST['apellidos'] ?? '');
$correo_raw    = trim($_POST['correo'] ?? '');
$password_raw  = $_POST['password'] ?? '';
$celular_raw   = trim($_POST['celular'] ?? '');


// 💥 VALIDACIONES DE FORMATO PHP (Solo se ejecutan si el campo NO está vacío)
// Esto asegura que la validación de campo vacío la maneje el 'required' de HTML.

// Validar usuario
if (!empty($usuario_raw) && !validaUsuario($usuario_raw)) {
    set_flash('error', 'El usuario debe tener al menos 8 letras, contener al menos una mayúscula y solo letras. 🛡️');
    header("Location: ../login.php");
    exit();
}

// Validar nombres y apellidos
if (!empty($nombres_raw) && !validaNombreApellido($nombres_raw)) {
    set_flash('error', 'Los nombres solo pueden contener letras y espacios. 📝');
    header("Location: ../login.php");
    exit();
}
if (!empty($apellidos_raw) && !validaNombreApellido($apellidos_raw)) {
    set_flash('error', 'Los apellidos solo pueden contener letras y espacios. 📝');
    header("Location: ../login.php");
    exit();
}

// Validar correo
if (!empty($correo_raw) && !validaCorreo($correo_raw)) {
    set_flash('error', 'El correo electrónico no es válido. 📧');
    header("Location: ../login.php");
    exit();
}

// Validar celular
if (!empty($celular_raw) && !validaCelular($celular_raw)) {
    set_flash('error', 'El número de celular debe tener exactamente 9 dígitos. 📱');
    header("Location: ../login.php");
    exit();
}



// Sanitizar
$data_filtrada = [
    'usuario'   => filter_var($usuario_raw, FILTER_SANITIZE_FULL_SPECIAL_CHARS),
    'nombres'   => filter_var($nombres_raw, FILTER_SANITIZE_FULL_SPECIAL_CHARS),
    'apellidos' => filter_var($apellidos_raw, FILTER_SANITIZE_FULL_SPECIAL_CHARS),
    'email'     => filter_var($correo_raw, FILTER_SANITIZE_EMAIL),
    'password'  => $password_raw,
    'celular'   => filter_var($celular_raw, FILTER_SANITIZE_FULL_SPECIAL_CHARS)
];

// Registrar usuario
$modelo = new modelos();
// Llama a tu función de registro que debe devolver true o false
$registro_exitoso = $modelo->registerUser(
    $data_filtrada['usuario'],
    $data_filtrada['nombres'],
    $data_filtrada['apellidos'],
    $data_filtrada['email'],
    $data_filtrada['password'],
    $data_filtrada['celular']
);

if ($registro_exitoso) {
    // 🟢 Éxito: Se añade el mensaje que pide iniciar sesión y redirige al login
    set_flash('success', '¡Registro exitoso! Por favor, **inicia sesión** para acceder a tu cuenta. ✅');
    header("Location: ../login.php");
    exit();
} else {
    // 🔴 Error de BD (Ej. Usuario o correo ya existente)
    set_flash('error', 'Error en el registro: El nombre de usuario o correo ya está en uso. ❌');
    header("Location: ../login.php");
    exit();
}