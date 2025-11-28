<?php

session_start();

//AQUI SE PROCESA LA INFORMACION DEL PRODUCTO SELECCIONADO DESDE EL CATALOGO O INICIO
//Y LO  AUTODIRIGE DESDE DONDE LO HA LLAMADO

$prod = $_POST['producto'] ?? '';
$precio_antes = $_POST['precio_antes'] ?? '';
$precio_desp = $_POST['precio_desp'] ?? '';
$ruta = $_POST['ruta'] ?? '';
$destinario = $_POST['destinario'] ?? '';   
$id = $_POST['id'] ?? '';
$page = $_POST['page'] ?? '';

// Validar que las variables no estén vacías

$_SESSION['compra_inicio'] = [
    'promo' => $prod,
    'antes' => $precio_antes,
    'desp' => $precio_desp,
    'ruta' => $ruta,
    'destinario' => $destinario,
    'id' => $id
];

if ($destinario === 'inicio') {
    header('location: /index.php');

} elseif ($destinario === 'catalogo') {
    // Redirigir a la misma página de catálogo si se proporcionó
    $redirect = '/paginas/catalogo.php';
    if (!empty($page) && is_numeric($page) && intval($page) > 1) {
        $redirect .= '?page=' . intval($page);
    }
    header('Location: ' . $redirect);

}
exit();
?>
