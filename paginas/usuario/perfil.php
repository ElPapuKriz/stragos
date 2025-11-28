<?php
include '../../bd/modificar_perfil.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Perfil de Usuario</title>
    <link rel="stylesheet" href="../../css/usuario/perfil.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body>

    <header>

        <div class="botones">
            <a href="/index.php"><button type="button">Inicio</button></a>
            <a href="/paginas/catalogo.php"><button type="button">Catálogo</button></a>
        </div>
    </header>

    <main id="main-registro-background"> 
        
        <section id="register-section">
            
            <div id="card-header-icon">
                <img src="/img/logo/logo.webp" alt="Logo S'Tragos">
            </div>
            
            <div id="register-form-container">
                
                <h1 style="text-align: center;">Actualizar Perfil</h1>
                
                <form class="formulario-perfil-grid" action="../../bd/actualizar.php" method="POST">
                    
                    <div id="input-group-nombres" class="input-group-perfil">
                        <label for="nombres">Nombres:</label>
                        <div id="input-container-nombres">
                            <i class="fas fa-file-signature"></i>
                            <input type="text" name="nombre" id="nombres" value="<?php echo htmlspecialchars($nombres ?? ''); ?>" required
                                title="Solo letras y espacios.">
                        </div>
                    </div>

                    <div id="input-group-apellidos" class="input-group-perfil">
                        <label for="apellidos">Apellidos:</label>
                        <div id="input-container-apellidos">
                            <i class="fas fa-file-signature"></i>
                            <input type="text" name="apellido" id="apellidos" value="<?php echo htmlspecialchars($apellidos ?? ''); ?>" required
                                title="Solo letras y espacios.">
                        </div>
                    </div>

                    <div id="input-group-correo" class="input-group-perfil">
                        <label for="correo">Correo Electrónico:</label>
                        <div id="input-container-correo">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="correo" id="correo" value="<?php echo htmlspecialchars($correo ?? ''); ?>" readonly
                                title="Debe ser un correo válido con @">
                        </div>
                    </div>

                    <div id="input-group-celular" class="input-group-perfil">
                        <label for="celular">Nro Celular:</label>
                        <div id="input-container-celular">
                            <i class="fas fa-mobile-alt"></i>
                            <input type="tel" name="numero" id="celular" value="<?php echo htmlspecialchars($celular ?? ''); ?>" required
                                pattern="[0-9]*" maxlength="9" minlength="9" inputmode="numeric"
                                title="Debe tener exactamente 9 dígitos numéricos.">
                        </div>
                    </div>

                    <div id="input-group-pais" class="input-group-perfil">
                        <label for="pais">País:</label>
                        <div id="input-container-pais">
                            <i class="fas fa-globe"></i>
                            <select id="pais" name="pais">
                                <option value="peru" <?php if (($pais ?? 'peru') === 'peru') echo 'selected'; ?>>Perú</option>
                                </select>
                        </div>
                    </div>
                    
                    <div id="register-button-wrap" style="margin-top: 15px;">
                        <button type="submit" class="btn-guardar" onclick="return confirm('¿Estás seguro de que deseas guardar los cambios en tu perfil?');">
                            Guardar cambios
                        </button>
                    </div>

                </form>
                
                <hr style="margin-top: 25px; margin-bottom: 25px; border-color: #eee;">
                
                <form action="../../bd/eliminar_cuenta.php" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.');" class="formulario-eliminar-wrap">
                    <button type="submit" class="btn-eliminar">
                        Eliminar cuenta
                    </button>
                </form>

            </div>
        </section>
        
    </main>

    <?php include_once "./../estructura/footer.php"; ?>

</body>

</html>