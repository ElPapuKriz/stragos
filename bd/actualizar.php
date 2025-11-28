<?php
session_start();
include_once "conexion.php";

// Verificar si el usuario está logueado
if (!isset($_SESSION['user'])) {
    header("Location: /index.php"); // Redirección a tu index en htdocs
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $conexionDB = new conexion();
        $conexion = $conexionDB->getConexion();

        $usuario = $_SESSION['user']; // Usuario actual en sesión
        $nombre = trim($_POST['nombre']);
        $apellido = trim($_POST['apellido']);
        $numero = trim($_POST['numero']);
        
        // Validar campos obligatorios
        if (empty($nombre) || empty($apellido) || empty($numero)) {
            header("Location: ../paginas/usuario/perfil.php");
            exit();
        }

        // Actualizar en la base de datos (correo no se modifica)
        $stmt = $conexion->prepare("
            UPDATE usuarios 
            SET nombres = ?, apellidos = ?, celular = ?
            WHERE usuario = ?
        ");
        $stmt->execute([$nombre, $apellido, $numero, $usuario]);

        // Actualizar datos en sesión
        $_SESSION['nombre'] = $nombre;
        $_SESSION['apellido'] = $apellido;
        $_SESSION['numero'] = $numero;

        // Redirigir con mensaje de éxito
        header("Location: ../paginas/usuario/perfil.php");
        exit();

   } catch (PDOException $e) {
        // Mostrar el error para poder solucionarlo
        echo "<h3>Error actualizando perfil: " . htmlspecialchars($e->getMessage()) . "</h3>";
        // También puedes redirigir o mostrar un enlace para volver
        echo '<a href=\"../paginas/usuario/perfil.php\">Volver al perfil</a>';
        exit();
    }
} else {
    header("Location: ../paginas/usuario/perfil.php");
    exit();
}
