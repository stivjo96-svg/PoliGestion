<?php
$tituloPagina = 'Editar cliente';
$cliente = $cliente ?? [];
// Componentes y navegación según el rol autorizado.
$paginaActivaMenu = 'clientes';
$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos']
];
if ((int) ($_SESSION['id_rol'] ?? 0) === 2) {
    $opcionesMenu = array_values(array_filter($opcionesMenu, static function ($opcion) {
        return in_array($opcion[0], ['clientes', 'pagos'], true);
    }));
}
$rutaCerrarSesion = 'index.php?pagina=logout';
$escapar = static function ($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
};
$mensaje = $_SESSION['mensaje_clientes'] ?? '';
$tipoMensaje = $_SESSION['tipo_mensaje'] ?? 'info';
if (!in_array($tipoMensaje, ['success', 'danger', 'warning', 'info'], true)) {
    $tipoMensaje = 'info';
}
unset($_SESSION['mensaje_clientes'], $_SESSION['tipo_mensaje']);
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<main class="main-content usuarios-page clientes-page">
    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="page-title"><i class="bi bi-pencil-square me-2" aria-hidden="true"></i>Editar cliente</h1>
            <p class="page-subtitle mb-0">Modificar los datos del cliente registrado</p>
        </div>
        <a href="index.php?pagina=clientes" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Volver a clientes</a>
    </section>
    <?php if ($mensaje !== ''): ?>
        <div class="alert alert-<?= $escapar($tipoMensaje) ?> alert-dismissible fade show" role="alert">
            <?= $escapar($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>
    <?php if (empty($cliente)): ?>
        <div class="alert alert-danger" role="alert">No se encontró el cliente solicitado.</div>
    <?php else: ?>
    <section class="card formulario-usuario">
        <div class="card-header formulario-usuario-encabezado">
            <div class="formulario-usuario-icono"><i class="bi bi-pencil-square" aria-hidden="true"></i></div>
            <div><h2 class="h5 mb-1">Datos personales del cliente</h2><p class="text-muted small mb-0">Los campos marcados con * son obligatorios.</p></div>
        </div>
        <form action="index.php?pagina=actualizar_cliente" method="POST">
            <input type="hidden" name="id_cliente" value="<?= $escapar($cliente['id_cliente']) ?>">
            <div class="card-body formulario-usuario-cuerpo">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="cedula" class="form-label">Cédula <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                            <input type="text" id="cedula" name="cedula" class="form-control" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" required value="<?= $escapar($cliente['cedula'] ?? '') ?>">
                        </div>
                        <div class="form-text">Ingrese los 10 dígitos de la cédula.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="nombres" class="form-label">Nombres <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill" aria-hidden="true"></i></span>
                            <input type="text" id="nombres" name="nombres" class="form-control" maxlength="100" required value="<?= $escapar($cliente['nombres'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="apellidos" class="form-label">Apellidos <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill" aria-hidden="true"></i></span>
                            <input type="text" id="apellidos" name="apellidos" class="form-control" maxlength="100" required value="<?= $escapar($cliente['apellidos'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone-fill" aria-hidden="true"></i></span>
                            <input type="tel" id="telefono" name="telefono" class="form-control" maxlength="15"  value="<?= $escapar($cliente['telefono'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                            <input type="email" id="correo" name="correo" class="form-control" maxlength="120"  value="<?= $escapar($cliente['correo'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="direccion" class="form-label">Dirección</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></span>
                            <input type="text" id="direccion" name="direccion" class="form-control" maxlength="200"  value="<?= $escapar($cliente['direccion'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="formulario-usuario-nota mt-4"><i class="bi bi-info-circle-fill" aria-hidden="true"></i><span>Verifica los datos personales antes de guardar. El registro de cliente no crea automáticamente una cuenta de acceso.</span></div>
            </div>
            <div class="formulario-usuario-acciones">
                <a href="index.php?pagina=clientes" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-2" aria-hidden="true"></i>Cancelar</a>
                <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-2" aria-hidden="true"></i>Guardar cambios</button>
            </div>
        </form>
    </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
