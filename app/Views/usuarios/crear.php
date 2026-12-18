<?php
$tituloPagina = 'Registrar nuevo usuario';
$clientesDisponibles = $clientesDisponibles ?? [];
$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos']
];
$rutaCerrarSesion = 'index.php?pagina=logout';
$paginaActivaMenu = 'usuarios';
$escapar = static function ($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
};
$roles = [
    1 => 'Administrador',
    2 => 'Cuidador',
    3 => 'Presidente Club de Vóley',
    4 => 'Cliente'
];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<main class="main-content usuarios-page usuarios-form-page">
    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="page-title"><i class="bi bi-person-plus-fill me-2" aria-hidden="true"></i>Registrar nuevo usuario</h1>
            <p class="page-subtitle mb-0">Crear una cuenta de acceso a PoliGestión</p>
        </div>
        <a href="index.php?pagina=usuarios" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Volver a usuarios
        </a>
    </section>

    <?php if (isset($_SESSION['mensaje_usuarios'])): ?>
        <?php
        $tipo = $_SESSION['tipo_mensaje'] ?? 'info';
        if (!in_array($tipo, ['success', 'danger', 'warning', 'info'], true)) {
            $tipo = 'info';
        }
        ?>
        <div class="alert alert-<?= $escapar($tipo) ?> alert-dismissible fade show" role="alert">
            <?= $escapar($_SESSION['mensaje_usuarios']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
        <?php unset($_SESSION['mensaje_usuarios'], $_SESSION['tipo_mensaje']); ?>
    <?php endif; ?>

    <section class="card formulario-usuario">
        <div class="card-header formulario-usuario-encabezado">
            <div class="formulario-usuario-icono"><i class="bi bi-person-plus-fill" aria-hidden="true"></i></div>
            <div>
                <h2 class="h5 mb-1">Datos de la cuenta</h2>
                <p class="text-muted small mb-0">Los campos marcados con * son obligatorios.</p>
            </div>
        </div>
        <form method="POST" action="index.php?pagina=guardar_usuario">
            <div class="card-body formulario-usuario-cuerpo">
                <div class="row g-4">
                <div class="col-md-6">
                    <label for="nombre_completo" class="form-label">Nombre completo <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-fill" aria-hidden="true"></i></span>
                        <input type="text" id="nombre_completo" name="nombre_completo" class="form-control"
                               placeholder="Ingrese el nombre completo" maxlength="150" autocomplete="off" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="correo" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                        <input type="email" id="correo" name="correo" class="form-control"
                               placeholder="usuario@correo.com" maxlength="120" autocomplete="off" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="nombre_usuario" class="form-label">Nombre de usuario <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                        <input type="text" id="nombre_usuario" name="nombre_usuario" class="form-control"
                               placeholder="Ingrese el nombre de usuario" maxlength="50" autocomplete="off" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="clave_nueva" class="form-label">Contraseña <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>
                        <input type="password" id="clave_nueva" name="clave" class="form-control"
                               placeholder="Ingrese una contraseña" minlength="8" autocomplete="new-password" aria-describedby="ayudaClave" required>
                        <button type="button" id="toggleClaveNueva" class="btn btn-outline-secondary" aria-label="Mostrar contraseña" aria-pressed="false">
                            <i class="bi bi-eye-slash" id="iconoClaveNueva" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div id="ayudaClave" class="form-text">Mínimo 8 caracteres.</div>
                </div>
                <div class="col-md-6">
                    <label for="id_rol" class="form-label">Rol del usuario <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i></span>
                        <select name="id_rol" id="id_rol" class="form-select" required>
                            <option value="">Seleccione un rol</option>
                            <?php foreach ($roles as $idRol => $nombreRol): ?>
                                <option value="<?= $idRol ?>"><?= $escapar($nombreRol) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 d-none" id="campo_cliente">
                    <label for="id_cliente" class="form-label">Seleccionar cliente registrado <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-vcard-fill" aria-hidden="true"></i></span>
                        <select name="id_cliente" id="id_cliente" class="form-select" disabled>
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clientesDisponibles as $cliente): ?>
                                <option value="<?= (int) $cliente['id_cliente'] ?>">
                                    <?= $escapar($cliente['cedula'] . ' - ' . $cliente['nombres'] . ' ' . $cliente['apellidos']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (empty($clientesDisponibles)): ?>
                        <p class="form-text text-danger mb-0">No hay clientes activos sin cuenta de acceso.</p>
                    <?php else: ?>
                        <p class="form-text mb-0">Vincule esta cuenta con un cliente previamente registrado.</p>
                    <?php endif; ?>
                </div>
                </div>
            </div>
            <div class="formulario-usuario-nota mx-4 mb-4">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                <span>La contraseña permitirá acceder al sistema según el rol asignado.</span>
            </div>
            <div class="formulario-usuario-acciones">
                <a href="index.php?pagina=usuarios" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-2" aria-hidden="true"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Guardar usuario
                </button>
            </div>
        </form>
    </section>
</main>

<script>
(function () {
    // Vincular la cuenta cuando se selecciona el rol Cliente.
    const rol = document.getElementById('id_rol');
    const campoCliente = document.getElementById('campo_cliente');
    const cliente = document.getElementById('id_cliente');

    function controlarCampoCliente() {
        const esCliente = rol.value === '4';
        campoCliente.classList.toggle('d-none', !esCliente);
        cliente.required = esCliente;
        cliente.disabled = !esCliente;
        if (!esCliente) cliente.value = '';
    }

    rol.addEventListener('change', controlarCampoCliente);
    controlarCampoCliente();

    // Un único evento para la contraseña del formulario de registro.
    const boton = document.getElementById('toggleClaveNueva');
    const clave = document.getElementById('clave_nueva');
    const icono = document.getElementById('iconoClaveNueva');

    boton.addEventListener('click', function () {
        const mostrar = clave.type === 'password';
        clave.type = mostrar ? 'text' : 'password';
        icono.classList.toggle('bi-eye', mostrar);
        icono.classList.toggle('bi-eye-slash', !mostrar);
        boton.setAttribute('aria-pressed', String(mostrar));
        boton.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
})();
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
