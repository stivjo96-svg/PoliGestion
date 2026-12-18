<?php
$tituloPagina = 'Editar usuario';
$usuario = $usuario ?? [];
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
            <h1 class="page-title"><i class="bi bi-person-gear me-2" aria-hidden="true"></i>Editar usuario</h1>
            <p class="page-subtitle mb-0">Modificar los datos de una cuenta de PoliGestión</p>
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
            <div class="formulario-usuario-icono"><i class="bi bi-person-gear" aria-hidden="true"></i></div>
            <div>
                <h2 class="h5 mb-1">Datos de la cuenta</h2>
                <p class="text-muted small mb-0">Los campos marcados con * son obligatorios.</p>
            </div>
        </div>
        <form method="POST" action="index.php?pagina=actualizar_usuario">
            <div class="card-body formulario-usuario-cuerpo">
                <input type="hidden" name="id_usuario" value="<?= (int) ($usuario['id_usuario'] ?? 0) ?>">
                <div class="row g-4">
                <div class="col-md-6">
                    <label for="nombre_completo" class="form-label">Nombre completo <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-fill" aria-hidden="true"></i></span>
                        <input type="text" id="nombre_completo" name="nombre_completo" class="form-control"
                               placeholder="Ingrese el nombre completo" value="<?= $escapar($usuario['nombre_completo'] ?? '') ?>" maxlength="150" autocomplete="off" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="correo" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                        <input type="email" id="correo" name="correo" class="form-control"
                               placeholder="usuario@correo.com" value="<?= $escapar($usuario['correo'] ?? '') ?>" maxlength="120" autocomplete="off" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="nombre_usuario" class="form-label">Nombre de usuario <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                        <input type="text" id="nombre_usuario" name="nombre_usuario" class="form-control"
                               placeholder="Ingrese el nombre de usuario" value="<?= $escapar($usuario['nombre_usuario'] ?? '') ?>" maxlength="50" autocomplete="off" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="id_rol" class="form-label">Rol del usuario <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i></span>
                        <select name="id_rol" id="id_rol" class="form-select" required>
                            <?php foreach ($roles as $idRol => $nombreRol): ?>
                                <option value="<?= $idRol ?>" <?= (int) ($usuario['id_rol'] ?? 0) === $idRol ? 'selected' : '' ?>><?= $escapar($nombreRol) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                </div>
            </div>
            <div class="formulario-usuario-nota mx-4 mb-4">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                <span>La edición no modifica la contraseña actual.</span>
            </div>
            <div class="formulario-usuario-acciones">
                <a href="index.php?pagina=usuarios" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-2" aria-hidden="true"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Guardar cambios
                </button>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
