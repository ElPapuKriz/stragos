<?php
session_start();
include_once __DIR__ . "/../bd/modelos.php";

// Verificar si el usuario es administrador
if (!isset($_SESSION['prioridad']) || $_SESSION['prioridad'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Determinar pestaña activa desde la sesión (por defecto 'productos')
$active_tab = 'productos';
if (isset($_SESSION['admin_view']['tab']) && in_array($_SESSION['admin_view']['tab'], ['productos','usuarios','mas_vendidos'])) {
    $active_tab = $_SESSION['admin_view']['tab'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - S'Tragos</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/carrito_flotante.css">
    <link rel="stylesheet" href="../css/logeado.css">
    <link rel="stylesheet" href="../css/admin_panel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://kit.fontawesome.com/b271d26b77.js" crossorigin="anonymous"></script>
    <script src="../js/logeado.js"></script>
</head>
<body>
    <?php
        include_once __DIR__ . "/estructura/header_main.php";
        getHeader("administrador");
    ?>
    
    <main>
        <div class="admin-container">
            <div style="text-align: center; margin-bottom: 20px;">
                <h1 style="margin: 0;">Panel de Administrador</h1>
                <div class="admin-tabs" style="display:flex;gap:12px;align-items:center;justify-content:center;margin-top:12px;">
                    <button class="tab-btn <?= $active_tab === 'productos' ? 'active' : '' ?>" onclick="navegarTab('productos')" id="btn-productos">Productos</button>
                    <button class="tab-btn <?= $active_tab === 'usuarios' ? 'active' : '' ?>" onclick="navegarTab('usuarios')" id="btn-usuarios">Usuarios</button>
                    <button class="tab-btn <?= $active_tab === 'mas_vendidos' ? 'active' : '' ?>" onclick="navegarTab('mas_vendidos')" id="btn-masvendidos">Más vendidos</button>
                </div>
            </div>
            
            <!-- CONTENEDOR DE TABS -->
            <div class="tabs-container">
                <div class="tab-content <?= $active_tab === 'productos' ? '' : 'hidden' ?>" id="tab-productos">
                    <h2>Gestión de Productos</h2>
                    
                    <button class="btn btn-agregar" onclick="abrirModalAgregarProducto()">Agregar Producto</button>
                    
                    <div class="tabla-scroll">
                        <table class="productos-tabla">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Producto</th>
                                    <th>Precio Antes</th>
                                    <th>Precio Actual</th>
                                    <th>Stock</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $modelo = new modelos();
                                    $ruta_img = "../img/catalogo/";
                                    $productos = $modelo->obtenerProductos($ruta_img);
                                    
                                    if (!empty($productos)) {
                                        foreach ($productos as $producto) {
                                        $stock_clase = $producto['stock'] > 0 ? 'disponible' : 'agotado';
                                        $stock_texto = $producto['stock'] > 0 ? $producto['stock'] . ' uds' : 'Agotado';
                                        
                                        echo '<tr>';
                                        echo '<td><img src="' . htmlspecialchars($producto['imagen']) . '" alt="' . htmlspecialchars($producto['producto']) . '" class="producto-img"></td>';
                                        echo '<td>' . htmlspecialchars($producto['producto']) . '</td>';
                                        echo '<td><span class="precio-antes">S/ ' . htmlspecialchars($producto['precio_antes']) . '</span></td>';
                                        echo '<td><span class="precio-desp">S/ ' . htmlspecialchars($producto['precio_desp']) . '</span></td>';
                                        echo '<td><span class="stock ' . $stock_clase . '">' . $stock_texto . '</span></td>';
                                        echo '<td>';
                                        echo '<div class="acciones">';
                                        echo '<button class="btn btn-editar" onclick="abrirModalEditarProducto(' . $producto['id'] . ')">Editar</button>';
                                        echo '<button class="btn btn-eliminar" onclick="eliminarProducto(' . $producto['id'] . ')">Eliminar</button>';
                                        echo '</div>';
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="6" style="text-align: center; padding: 20px;">No hay productos disponibles</td></tr>';
                                }
                            ?>
                        </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-content <?= $active_tab === 'usuarios' ? '' : 'hidden' ?>" id="tab-usuarios">
                    <h2>Gestión de Usuarios</h2>
                    
                    <div class="tabla-scroll">
                        <table class="productos-tabla">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Nombre Completo</th>
                                    <th>Correo</th>
                                    <th>Celular</th>
                                    <th>Prioridad</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $usuarios = $modelo->obtenerUsuarios();
                                    
                                    if (!empty($usuarios)) {
                                        foreach ($usuarios as $usuario) {
                                            $prioridad_clase = strtolower($usuario['prioridad']) === 'admin' ? 'admin' : 'usuario';
                                        $nombre_completo = htmlspecialchars($usuario['nombres']) . ' ' . htmlspecialchars($usuario['apellidos']);
                                        
                                        echo '<tr>';
                                        echo '<td><strong>' . htmlspecialchars($usuario['usuario']) . '</strong></td>';
                                        echo '<td>' . $nombre_completo . '</td>';
                                        echo '<td>' . htmlspecialchars($usuario['correo']) . '</td>';
                                        echo '<td>' . htmlspecialchars($usuario['celular']) . '</td>';
                                        echo '<td><span class="prioridad ' . $prioridad_clase . '">' . ucfirst($usuario['prioridad']) . '</span></td>';
                                        echo '<td>';
                                        echo '<div class="acciones">';
                                        echo '<button class="btn btn-editar" onclick="editarUsuario(' . $usuario['id'] . ')">Editar</button>';
                                        echo '<button class="btn btn-eliminar" onclick="eliminarUsuario(' . $usuario['id'] . ')">Eliminar</button>';
                                        // Botón para ver pedidos del usuario
                                        $usr = htmlspecialchars($usuario['usuario'], ENT_QUOTES);
                                        echo '<button class="btn btn-ver" onclick="verPedidos(\'' . $usr . '\')">Ver Pedidos</button>';
                                        echo '</div>';
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="6" style="text-align: center; padding: 20px;">No hay usuarios disponibles</td></tr>';
                                }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-content <?= $active_tab === 'mas_vendidos' ? '' : 'hidden' ?>" id="tab-masvendidos">
                    <h2>Gestión: Más Vendidos</h2>
                    <p>Marca hasta <strong>9</strong> productos como "Más vendidos"; la página inicio mostrará esos 9.</p>
                    <div class="tabla-scroll">
                        <table class="productos-tabla">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Más Vendido</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    // Listar todos los productos con indicador si están en mas_vendidos
                                    $all = $modelo->obtenerProductos($ruta_img);
                                    // Obtener ids marcados
                                    $marked = [];
                                    try {
                                        include_once __DIR__ . "/../bd/conexion.php";
                                        $dbx = new conexion();
                                        $cx = $dbx->getConexion();
                                        $s = $cx->query('SELECT product_id FROM mas_vendidos');
                                        $marked = $s->fetchAll(PDO::FETCH_COLUMN);
                                    } catch (Exception $e) {
                                        $marked = [];
                                    }

                                    foreach ($all as $p) {
                                        $is = in_array($p['id'], $marked) ? true : false;
                                        echo '<tr>';
                                        echo '<td><img src="' . htmlspecialchars($p['imagen']) . '" class="producto-img" alt=""></td>';
                                        echo '<td>' . htmlspecialchars($p['producto']) . '</td>';
                                        echo '<td><span class="precio-desp">S/ ' . htmlspecialchars($p['precio_desp']) . '</span></td>';
                                        echo '<td><span class="stock ' . ($p['stock']>0? 'disponible':'agotado') . '">' . ($p['stock']>0? $p['stock'] . ' uds' : 'Agotado') . '</span></td>';
                                        $btnClass = $is ? 'btn-editar' : 'btn-agregar';
                                        $btnText = $is ? '✓ Más vendido' : 'Marcar como más vendido';
                                        echo '<td><button class="btn ' . $btnClass . '" onclick="toggleMasVendido(' . intval($p['id']) . ', this)">' . $btnText . '</button></td>';
                                        echo '</tr>';
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal para editar usuario -->
    <div id="modal-editar-usuario" class="modal-overlay">
        <div class="modal-content modal-editar">
            <div class="modal-header">
                <h2>✏️ Editar Usuario</h2>
                <button type="button" class="modal-close" onclick="cerrarModalUsuario()">&times;</button>
            </div>
            
            <form id="form-editar-usuario" class="modal-form">
                <input type="hidden" name="id" id="edit-id">
                
                <div class="form-group">
                    <label for="edit-usuario">Usuario:</label>
                    <input type="text" id="edit-usuario" name="usuario" required placeholder="Ingresa el usuario">
                    <span class="form-help">Mínimo 8 caracteres, una mayúscula</span>
                </div>

                <div class="form-group">
                    <label for="edit-nombres">Nombres:</label>
                    <input type="text" id="edit-nombres" name="nombres" required placeholder="Nombres">
                </div>

                <div class="form-group">
                    <label for="edit-apellidos">Apellidos:</label>
                    <input type="text" id="edit-apellidos" name="apellidos" required placeholder="Apellidos">
                </div>

                <div class="form-group">
                    <label for="edit-correo">Correo Electrónico:</label>
                    <input type="email" id="edit-correo" name="correo" required placeholder="correo@ejemplo.com">
                </div>

                <div class="form-group">
                    <label for="edit-celular">Celular:</label>
                    <input type="text" id="edit-celular" name="celular" required placeholder="987654321" pattern="^\d{9}$">
                    <span class="form-help">9 dígitos</span>
                </div>

                <div class="form-group">
                    <label for="edit-prioridad">Prioridad:</label>
                    <select id="edit-prioridad" name="prioridad" required>
                        <option value="usuario">Usuario</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn btn-editar">Guardar Cambios</button>
                    <button type="button" class="btn btn-cancelar" onclick="cerrarModalUsuario()">✕ Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal para agregar producto -->
    <div id="modal-agregar-producto" class="modal-overlay">
        <div class="modal-content modal-editar">
            <div class="modal-header">
                <h2>➕ Agregar Producto</h2>
                <button type="button" class="modal-close" onclick="cerrarModalAgregarProducto()">&times;</button>
            </div>
            
            <form id="form-agregar-producto" class="modal-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="agregar-prod-nombre">Nombre Producto:</label>
                    <input type="text" id="agregar-prod-nombre" name="producto" required placeholder="Nombre del producto">
                </div>

                <div class="form-group">
                    <label for="agregar-prod-precio-antes">Precio Anterior (S/):</label>
                    <input type="number" id="agregar-prod-precio-antes" name="precio_antes" step="0.01" required placeholder="0.00">
                </div>

                <div class="form-group">
                    <label for="agregar-prod-precio-desp">Precio Actual (S/):</label>
                    <input type="number" id="agregar-prod-precio-desp" name="precio_desp" step="0.01" required placeholder="0.00">
                </div>

                <div class="form-group">
                    <label for="agregar-prod-stock">Stock:</label>
                    <input type="number" id="agregar-prod-stock" name="stock" min="0" required placeholder="Cantidad">
                </div>

                <div class="form-group">
                    <label for="agregar-prod-imagen-name">Nombre de la imagen:</label>
                    <input type="text" id="agregar-prod-imagen-name" name="imagen" required placeholder="nombre_imagen (sin extensión)">
                    <span class="form-help">Sin extensión, se agregará .webp automáticamente</span>
                </div>

                <div class="form-group">
                    <label for="agregar-prod-imagen-archivo">Seleccionar imagen:</label>
                    <input type="file" id="agregar-prod-imagen-archivo" name="imagen_archivo" accept=".webp" required>
                    <span class="form-help">Solo WebP</span>
                </div>

                <div id="preview-imagen-agregar" style="margin: 15px 0; text-align: center;">
                    <img id="preview-img-agregar" style="max-width: 200px; max-height: 200px; border-radius: 6px; display: none;">
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn btn-editar">Crear Producto</button>
                    <button type="button" class="btn btn-cancelar" onclick="cerrarModalAgregarProducto()">✕ Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal para editar producto -->
    <div id="modal-editar-producto" class="modal-overlay">
        <div class="modal-content modal-editar">
            <div class="modal-header">
                <h2>✏️ Editar Producto</h2>
                <button type="button" class="modal-close" onclick="cerrarModalEditarProducto()">&times;</button>
            </div>
            
            <form id="form-editar-producto" class="modal-form" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit-prod-id">
                
                <div class="form-group">
                    <label for="edit-prod-nombre">Nombre Producto:</label>
                    <input type="text" id="edit-prod-nombre" name="producto" required placeholder="Nombre del producto">
                </div>

                <div class="form-group">
                    <label for="edit-prod-precio-antes">Precio Anterior (S/):</label>
                    <input type="number" id="edit-prod-precio-antes" name="precio_antes" step="0.01" required placeholder="0.00">
                </div>

                <div class="form-group">
                    <label for="edit-prod-precio-desp">Precio Actual (S/):</label>
                    <input type="number" id="edit-prod-precio-desp" name="precio_desp" step="0.01" required placeholder="0.00">
                </div>

                <div class="form-group">
                    <label for="edit-prod-stock">Stock:</label>
                    <input type="number" id="edit-prod-stock" name="stock" min="0" required placeholder="Cantidad">
                </div>

                <div class="form-group">
                    <label for="edit-prod-imagen-name">Nombre de la imagen:</label>
                    <input type="text" id="edit-prod-imagen-name" name="imagen" required placeholder="nombre_imagen (sin extensión)">
                    <span class="form-help">Sin extensión, se agregará .webp automáticamente</span>
                </div>

                <div class="form-group">
                    <label for="edit-prod-imagen-archivo">Seleccionar imagen:</label>
                    <input type="file" id="edit-prod-imagen-archivo" name="imagen_archivo" accept=".webp">
                    <span class="form-help">Solo WebP (Opcional, no cambiar si no lo requieres)</span>
                </div>

                <div id="preview-imagen-editar" style="margin: 15px 0; text-align: center;">
                    <p style="font-size: 12px; color: #666; margin-bottom: 10px;">Imagen actual:</p>
                    <img id="preview-img-editar" style="max-width: 200px; max-height: 200px; border-radius: 6px; display: none;">
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn btn-editar">Guardar Cambios</button>
                    <button type="button" class="btn btn-cancelar" onclick="cerrarModalEditarProducto()">✕ Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal para ver pedidos de un usuario -->
    <div id="modal-pedidos" class="modal-overlay" style="display:none;">
        <div class="modal-content modal-editar" style="max-width:900px; width:95%;">
            <div class="modal-header">
                <h2>Pedidos del usuario</h2>
                <button type="button" class="modal-close" onclick="cerrarModalPedidos()">&times;</button>
            </div>
            <div class="modal-body" id="modal-pedidos-body" style="max-height:60vh;overflow:auto;padding:12px;">
                <p>Cargando pedidos...</p>
            </div>
            <div class="modal-actions" style="justify-content:flex-end;padding:12px;">
                <button class="btn btn-cancelar" onclick="cerrarModalPedidos()">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Modal para visualizar comprobante -->
    <div id="modal-comprobante" class="modal-overlay" style="display:none;">
        <div class="modal-content" style="max-width:600px; width:90%;">
            <div class="modal-header">
                <h2>Comprobante de pago</h2>
                <button type="button" class="modal-close" onclick="closeModalComprobante()">&times;</button>
            </div>
            <div class="modal-body" style="padding:12px; text-align:center;">
                <img id="modal-comprobante-img" src="" alt="Comprobante" style="max-width:100%; height:auto; border-radius:6px; box-shadow:0 4px 12px rgba(0,0,0,0.15);" />
            </div>
            <div class="modal-actions" style="justify-content:center;padding:12px;">
                <button class="btn btn-cancelar" onclick="closeModalComprobante()">Cerrar</button>
            </div>
        </div>
    </div>

    <?php
        include_once __DIR__ . "/estructura/footer.php";
    ?>

    <script src="../js/admin_panel.js"></script>
    <script>
        // Inicializar la pestaña activa desde la sesión (el JS externo manejará el guardado)
        (function(){
            var initial = '<?php echo addslashes($active_tab); ?>';
            try {
                if (initial) navegarTab(initial);
            } catch (e) {
                console && console.warn && console.warn('navegarTab no disponible', e);
            }
        })();
    </script>
</body>
</html>
