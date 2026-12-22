<?php
$esConsultaVoley = (int) ($_SESSION['id_rol'] ?? 0) === 3;
$tituloPagina = $esConsultaVoley ? 'Reservaciones de vóley' : 'Gestión de reservaciones';
$paginaActivaMenu = 'reservas';
$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos']
];
$rutaCerrarSesion = 'index.php?pagina=logout';
$escapar = static function ($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); };
$reservas = $reservas ?? [];
$mensaje = $_SESSION['mensaje_reserva'] ?? '';
$tipoMensaje = $_SESSION['tipo_mensaje_reserva'] ?? 'info';
if (!in_array($tipoMensaje, ['success', 'danger', 'warning', 'info'], true)) { $tipoMensaje = 'info'; }
unset($_SESSION['mensaje_reserva'], $_SESSION['tipo_mensaje_reserva']);
$estados = ['Pendiente' => 0, 'Confirmada' => 0, 'Finalizada' => 0, 'Cancelada' => 0, 'Rechazada' => 0];
$instalacionesFiltro = [];
foreach ($reservas as $reserva) {
    $estado = $reserva['estado'] ?? '';
    if (isset($estados[$estado])) { $estados[$estado]++; }
    $nombre = (string) ($reserva['nombre_instalacion'] ?? '');
    if ($nombre !== '') { $instalacionesFiltro[] = $nombre; }
}
$instalacionesFiltro = array_unique($instalacionesFiltro);
natcasesort($instalacionesFiltro);
$total = count($reservas);
$indicadores = [
    ['Total', $total, 'total', 'calendar3', '', ''],
    ['Pendientes', $estados['Pendiente'], 'total', 'clock-fill', '#D97706', '#FEF3C7'],
    ['Confirmadas', $estados['Confirmada'], 'activo', 'calendar-check-fill', '', ''],
    ['Finalizadas', $estados['Finalizada'], 'total', 'check-circle-fill', '#0866C6', '#DBEAFE'],
    ['Canceladas', $estados['Cancelada'], 'inactivo', 'calendar-x-fill', '', ''],
    ['Rechazadas', $estados['Rechazada'], 'bloqueado', 'x-circle-fill', '', '']
];
$clasesEstado = ['Pendiente' => 'estado-pendiente', 'Confirmada' => 'estado-confirmada', 'Finalizada' => 'estado-finalizada', 'Cancelada' => 'estado-inactivo', 'Rechazada' => 'estado-rechazada'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content usuarios-page reservas-page">
    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div><h1 class="page-title"><i class="bi bi-calendar-check-fill me-2" aria-hidden="true"></i><?= $escapar($tituloPagina) ?></h1>
        <p class="page-subtitle mb-0"><?= $esConsultaVoley ? 'Consulta de las canchas de vóley (solo lectura)' : 'Administración de solicitudes del Polideportivo Los Ceibos' ?></p></div>
        <?php if (!$esConsultaVoley): ?><a href="index.php?pagina=crear_reserva" class="btn btn-success btn-nuevo"><i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Nueva reservación</a><?php endif; ?>
    </section>
    <?php if ($mensaje !== ''): ?>
        <div class="alert alert-<?= $escapar($tipoMensaje) ?> alert-dismissible fade show" role="alert"><?= $escapar($mensaje) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>
    <?php endif; ?>
    <section class="row g-3 mb-4" aria-label="Indicadores de reservaciones">
        <?php foreach ($indicadores as $indicador): ?>
            <div class="col-12 col-sm-6 col-lg-4 col-xxl-2">
                <div class="usuario-indicador indicador-<?= $escapar($indicador[2]) ?>" <?= $indicador[4] !== '' ? 'style="--color-indicador:' . $escapar($indicador[4]) . ';--fondo-indicador:' . $escapar($indicador[5]) . '"' : '' ?>>
                    <div class="indicador-icono"><i class="bi bi-<?= $escapar($indicador[3]) ?>" aria-hidden="true"></i></div>
                    <div><span><?= $escapar($indicador[0]) ?></span><h3><?= (int) $indicador[1] ?></h3></div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
    <section class="card modulo-filtros mb-4"><div class="card-body"><div class="row g-3 align-items-end">
        <div class="col-md-6 col-xl-4"><label for="buscarReserva" class="form-label">Buscar reservación</label><div class="input-group"><span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span><input id="buscarReserva" type="search" class="form-control" placeholder="Cliente, instalación o ID..."></div></div>
        <div class="col-md-6 col-xl-2"><label for="estadoReserva" class="form-label">Estado</label><select id="estadoReserva" class="form-select"><option value="">Todos</option><?php foreach ($estados as $estado => $cantidad): ?><option value="<?= $escapar($estado) ?>"><?= $escapar($estado) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-6 col-xl-3"><label for="instalacionReserva" class="form-label">Instalación</label><select id="instalacionReserva" class="form-select"><option value="">Todas</option><?php foreach ($instalacionesFiltro as $nombre): ?><option value="<?= $escapar($nombre) ?>"><?= $escapar($nombre) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-6 col-xl-2"><label for="fechaReserva" class="form-label">Fecha</label><input type="date" id="fechaReserva" class="form-control"></div>
        <div class="col-12 col-xl-1"><button type="button" id="limpiarReservas" class="btn btn-outline-secondary w-100" aria-label="Limpiar filtros" title="Limpiar filtros"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></button></div>
    </div></div></section>
    <section class="card modulo-tabla">
        <div class="card-header modulo-tabla-encabezado"><h5 class="mb-0"><i class="bi bi-list-ul me-2" aria-hidden="true"></i>Reservaciones registradas</h5><span class="contador-registros" id="contadorReservas" aria-live="polite"><?= $total ?> de <?= $total ?> reservaciones</span></div>
        <div class="card-body"><div class="table-responsive">
            <table class="table table-hover align-middle tabla-usuarios">
                <thead><tr><th>ID</th><th>Cliente</th><th>Instalación</th><th>Fecha</th><th>Horario</th><th>Tarifa base</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                <?php foreach ($reservas as $reserva): ?>
                    <?php $estado = (string) $reserva['estado']; $id = (int) $reserva['id_reserva']; ?>
                    <tr class="fila-reserva" data-estado="<?= $escapar($estado) ?>" data-instalacion="<?= $escapar($reserva['nombre_instalacion']) ?>" data-fecha="<?= $escapar($reserva['fecha_reserva']) ?>" data-busqueda="<?= $escapar($id . ' #' . $id . ' ' . $reserva['nombre_cliente'] . ' ' . $reserva['nombre_instalacion']) ?>">
                        <td class="text-muted">#<?= $id ?></td>
                        <td><div class="usuario-nombre"><div class="usuario-tabla-avatar"><i class="bi bi-person-fill" aria-hidden="true"></i></div><strong><?= $escapar($reserva['nombre_cliente']) ?></strong></div></td>
                        <td><?= $escapar($reserva['nombre_instalacion']) ?></td>
                        <td class="text-nowrap"><?= $escapar(implode('/', array_reverse(explode('-', $reserva['fecha_reserva'])))) ?></td>
                        <td class="text-nowrap"><?= $escapar(substr($reserva['hora_inicio'], 0, 5)) ?> – <?= $escapar(substr($reserva['hora_fin'], 0, 5)) ?></td>
                        <td class="fw-semibold text-nowrap">$<?= number_format((float) $reserva['valor_tarifa'], 2) ?></td>
                        <td><span class="estado <?= $clasesEstado[$estado] ?? 'estado-desconocido' ?>"><?= $escapar($estado) ?></span></td>
                        <td>
                            <?php if (!$esConsultaVoley && $estado === 'Pendiente'): ?>
                                <div class="d-flex flex-wrap gap-2">
                                    <form method="POST" action="index.php?pagina=cambiar_estado_reserva" onsubmit="return confirm('¿Confirmar esta solicitud?');">
                                        <input type="hidden" name="id_reserva" value="<?= $id ?>"><input type="hidden" name="nuevo_estado" value="Confirmada">
                                        <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-lg me-1" aria-hidden="true"></i>Confirmar</button>
                                    </form>
                                    <form method="POST" action="index.php?pagina=cambiar_estado_reserva" onsubmit="return confirm('¿Rechazar esta solicitud?');">
                                        <input type="hidden" name="id_reserva" value="<?= $id ?>"><input type="hidden" name="nuevo_estado" value="Rechazada">
                                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg me-1" aria-hidden="true"></i>Rechazar</button>
                                    </form>
                                </div>
                            <?php else: ?><span class="text-muted small">Sin acciones</span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr id="sinResultadosReserva" <?= $total ? 'hidden' : '' ?>><td colspan="8" class="tabla-sin-resultados"><i class="bi bi-calendar-x" aria-hidden="true"></i><p class="mb-0"><?= $total ? 'No se encontraron reservaciones con esos filtros.' : 'Todavía no existen reservaciones registradas.' ?></p></td></tr>
                </tbody>
            </table>
        </div><p class="text-muted small mb-0 mt-3"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>La tarifa base no equivale necesariamente al total a pagar por la reservación.</p></div>
    </section>
</main>
<script>
(function () {
    const buscar = document.getElementById('buscarReserva'), estado = document.getElementById('estadoReserva'), instalacion = document.getElementById('instalacionReserva'), fecha = document.getElementById('fechaReserva');
    const filas = document.querySelectorAll('.fila-reserva');
    const normalizar = t => t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    function filtrar() {
        let visibles = 0;
        filas.forEach(fila => {
            const coincide = normalizar(fila.dataset.busqueda).includes(normalizar(buscar.value)) && (!estado.value || fila.dataset.estado === estado.value) && (!instalacion.value || fila.dataset.instalacion === instalacion.value) && (!fecha.value || fila.dataset.fecha === fecha.value);
            fila.hidden = !coincide;
            if (coincide) visibles++;
        });
        document.getElementById('sinResultadosReserva').hidden = visibles !== 0;
        document.getElementById('contadorReservas').textContent = visibles + ' de ' + filas.length + ' reservaciones';
    }
    buscar.addEventListener('input', filtrar);
    [estado, instalacion, fecha].forEach(campo => campo.addEventListener('change', filtrar));
    document.getElementById('limpiarReservas').addEventListener('click', () => { [buscar, estado, instalacion, fecha].forEach(campo => campo.value = ''); filtrar(); buscar.focus(); });
    filtrar();
})();
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
