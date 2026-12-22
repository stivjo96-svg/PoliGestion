<?php
$esc = static function ($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de clientes | PoliGestión</title>
    <link rel="stylesheet" href="assets/css/registro-cliente.css">
</head>
<body class="pg-registro">
    <main class="pg-registro-card">
        <header class="pg-registro-header">
            <a href="index.php?pagina=login" class="pg-registro-marca">PoliGestión<span>.</span></a>
            <p class="pg-registro-subtitulo">Polideportivo Los Ceibos</p>
            <h1><?= $exito ? '¡Cuenta creada!' : 'Crea tu cuenta' ?></h1>
            <p><?= $exito
                ? 'Ya puedes iniciar sesión como cliente.'
                : 'Regístrate como cliente para consultar y solicitar reservas.' ?></p>
        </header>

        <?php if ($exito): ?>
            <div class="pg-registro-exito" role="status">
                Tu cuenta y tu perfil de cliente se registraron correctamente.
            </div>
            <a href="index.php?pagina=login" class="pg-registro-boton">Iniciar sesión</a>
        <?php else: ?>

            <?php if (!empty($errores)): ?>
                <div class="pg-registro-error" role="alert">
                    <strong>Revisa la siguiente información:</strong>
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= $esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?pagina=registro_cliente">
                <input type="hidden" name="csrf_token" value="<?= $esc($csrf) ?>">

                <fieldset>
                    <legend>Datos personales</legend>
                    <div class="pg-registro-grid">
                        <div class="pg-registro-campo">
                            <label for="nombres">Nombres *</label>
                            <input id="nombres" name="nombres" type="text" autocomplete="given-name"
                                maxlength="100" required value="<?= $esc($datos['nombres']) ?>">
                        </div>
                        <div class="pg-registro-campo">
                            <label for="apellidos">Apellidos *</label>
                            <input id="apellidos" name="apellidos" type="text" autocomplete="family-name"
                                maxlength="100" required value="<?= $esc($datos['apellidos']) ?>">
                        </div>
                        <div class="pg-registro-campo">
                            <label for="cedula">Cédula *</label>
                            <input id="cedula" name="cedula" type="text" inputmode="numeric"
                                pattern="[0-9]{10}" maxlength="10" required value="<?= $esc($datos['cedula']) ?>">
                        </div>
                        <div class="pg-registro-campo">
                            <label for="telefono">Teléfono</label>
                            <input id="telefono" name="telefono" type="tel" autocomplete="tel"
                                maxlength="15" value="<?= $esc($datos['telefono']) ?>">
                        </div>
                        <div class="pg-registro-campo">
                            <label for="correo">Correo electrónico *</label>
                            <input id="correo" name="correo" type="email" autocomplete="email"
                                maxlength="120" required value="<?= $esc($datos['correo']) ?>">
                        </div>
                        <div class="pg-registro-campo">
                            <label for="direccion">Dirección</label>
                            <input id="direccion" name="direccion" type="text" autocomplete="street-address"
                                maxlength="200" value="<?= $esc($datos['direccion']) ?>">
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Datos de acceso</legend>
                    <div class="pg-registro-grid">
                        <div class="pg-registro-campo pg-registro-ancho">
                            <label for="nombre_usuario">Nombre de usuario *</label>
                            <input id="nombre_usuario" name="nombre_usuario" type="text" autocomplete="username"
                                minlength="4" maxlength="50" required value="<?= $esc($datos['nombre_usuario']) ?>"
                                aria-describedby="ayuda-usuario">
                            <small id="ayuda-usuario">Letras, números, punto, guion o guion bajo.</small>
                        </div>
                        <div class="pg-registro-campo">
                            <label for="clave">Contraseña *</label>
                            <input id="clave" name="clave" type="password" autocomplete="new-password"
                                minlength="12" maxlength="72" required aria-describedby="ayuda-clave">
                            <small id="ayuda-clave">Mínimo 12 caracteres (máximo 72 bytes).</small>
                        </div>
                        <div class="pg-registro-campo">
                            <label for="confirmar_clave">Confirmar contraseña *</label>
                            <input id="confirmar_clave" name="confirmar_clave" type="password"
                                autocomplete="new-password" minlength="12" maxlength="72" required>
                        </div>
                    </div>
                </fieldset>

                <p class="pg-registro-nota">* Campos obligatorios. El registro público es únicamente para clientes.</p>
                <button class="pg-registro-boton" type="submit">Crear cuenta</button>
                <p class="pg-registro-regresar">¿Ya tienes cuenta? <a href="index.php?pagina=login">Inicia sesión</a></p>
            </form>
        <?php endif; ?>

        <footer>© 2026 PoliGestión</footer>
    </main>
</body>
</html>
