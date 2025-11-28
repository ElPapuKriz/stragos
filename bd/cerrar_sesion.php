<?php
session_start();
// Destruir variables específicas de sesión
/* unset($_SESSION['nombre']);
unset($_SESSION['apellido']);
unset($_SESSION['correo']);
unset($_SESSION['numero']); */
// Destruir toda la sesión si lo deseas
session_destroy();
header('Location: ../login.php');
exit();
