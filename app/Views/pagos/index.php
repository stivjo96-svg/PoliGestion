<?php
$tituloPagina = 'Gestión de pagos';
$paginaActivaMenu = 'pagos';
$idRol = (int) ($_SESSION['id_rol'] ?? 0);
$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos']
];
if ($idRol !== 1) {
    $permitidos = $idRol === 2 ? ['clientes', 'pagos'] : ['pagos'];
    $opcionesMenu = array_values(array_filter($opcionesMenu, static function ($opcion) use ($permitidos) {
        return in_array($opcion[0], $permitidos, true);
    }));
}
$rutaCerrarSesion = 'index.php?pagina=logout';
$escapar = static function ($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); };
$moneda = static function ($valor) { return '$' . number_format((float) $valor, 2); };
$mensaje = $_SESSION['mensaje_pago'] ?? '';
$tipoMensaje = $_SESSION['tipo_mensaje_pago'] ?? 'info';
if (!in_array($tipoMensaje, ['success', 'danger', 'warning', 'info'], true)) { $tipoMensaje = 'info'; }
unset($_SESSION['mensaje_pago'], $_SESSION['tipo_mensaje_pago']);
$reservas = $reservas ?? [];
// La ruta actual ya entrega $controlador y $reservas; no requiere cambios.
$historialDisponible = true;
try {
    $historial = $controlador->listarHistorialPagos($idRol);
} catch (Throwable $e) {
    error_log('PoliGestión - historial de pagos: ' . $e->getMessage());
    $historial = [];
    $historialDisponible = false;
}
$totalPendiente = 0;
$totalesReserva = [];
$importesInvalidos = 0;
$instalacionesFiltro = [];
foreach ($reservas as $reserva) {
    $total = $controlador->calcularTotalReserva($reserva);
    $totalesReserva[(int) $reserva['id_reserva']] = $total;
    if ($total !== false && $total > 0) { $totalPendiente += $total; } else { $importesInvalidos++; }
    $instalacionesFiltro[$reserva['nombre_instalacion']] = $reserva['nombre_instalacion'];
}
$totalRecaudado = 0;
$pagosRealizados = 0;
$ingresosMes = 0;
$mesActual = (new DateTimeImmutable('now', new DateTimeZone('America/Guayaquil')))->format('Y-m');
$metodos = [];
foreach ($historial as $pago) {
    $instalacionesFiltro[$pago['nombre_instalacion']] = $pago['nombre_instalacion'];
    if (!empty($pago['metodo_pago'])) { $metodos[$pago['metodo_pago']] = $pago['metodo_pago']; }
    if ($pago['estado'] === 'Pagado') {
        $pagosRealizados++;
        $totalRecaudado += (float) $pago['monto'];
        if (substr((string) $pago['fecha_pago'], 0, 7) === $mesActual) { $ingresosMes += (float) $pago['monto']; }
    }
}
natcasesort($instalacionesFiltro);
natcasesort($metodos);
$indicadores = [
    ['Total recaudado', $historialDisponible ? $moneda($totalRecaudado) : '—', 'total', 'wallet2'],
    ['Pagos realizados', $historialDisponible ? $pagosRealizados : '—', 'activo', 'check-circle-fill'],
    ['Reservas por cobrar', count($reservas), 'inactivo', 'clock-history'],
    ['Ingresos del mes', $historialDisponible ? $moneda($ingresosMes) : '—', 'total', 'graph-up-arrow']
];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content usuarios-page pagos-page">
    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div><h1 class="page-title"><i class="bi bi-cash-stack me-2" aria-hidden="true"></i>Gestión de pagos</h1><p class="page-subtitle mb-0">Registro y control de pagos del Polideportivo Los Ceibos</p></div>
        <a class="btn btn-success btn-nuevo" href="#pendientesPago"><i class="bi bi-cash-coin me-2" aria-hidden="true"></i>Registrar pago</a>
    </section>
    <?php if ($mensaje !== ''): ?>
        <div class="alert alert-<?= $escapar($tipoMensaje) ?> alert-dismissible fade show" role="alert"><?= $escapar($mensaje) ?><button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>
    <?php endif; ?>
    <?php if (!$historialDisponible): ?><div class="alert alert-warning">No se pudo consultar el historial de pagos. Los indicadores históricos no están disponibles; el listado de reservaciones por cobrar se mantiene.</div><?php endif; ?>
    <section class="row g-3 mb-4" aria-label="Indicadores de pagos">
        <?php foreach ($indicadores as $indicador): ?>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="usuario-indicador indicador-<?= $escapar($indicador[2]) ?>">
                    <div class="indicador-icono"><i class="bi bi-<?= $escapar($indicador[3]) ?>" aria-hidden="true"></i></div>
                    <div class="text-break"><span><?= $escapar($indicador[0]) ?></span><h3 class="fs-4"><?= $escapar($indicador[1]) ?></h3></div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
    <div class="formulario-usuario-nota mb-4"><i class="bi bi-info-circle-fill" aria-hidden="true"></i><span>Los importes y registros corresponden a las instalaciones autorizadas para tu rol. Los ingresos mostrados son cobros realizados, no el saldo de caja ni el total de movimientos financieros aprobados.</span></div>
    <section class="card modulo-filtros mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-xl-4"><label for="buscarPago" class="form-label">Buscar pago o reservación</label><div class="input-group"><span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span><input type="search" id="buscarPago" class="form-control" placeholder="Cliente, instalación, ID o recibo..."></div></div>
                <div class="col-12 col-md-6 col-xl-3"><label for="filtroInstalacionPago" class="form-label">Instalación</label><select id="filtroInstalacionPago" class="form-select"><option value="">Todas las instalaciones</option><?php foreach ($instalacionesFiltro as $instalacion): ?><option value="<?= $escapar($instalacion) ?>"><?= $escapar($instalacion) ?></option><?php endforeach; ?></select></div>
                <div class="col-6 col-md-4 col-xl-2"><label for="fechaDesdePago" class="form-label">Desde</label><input type="date" id="fechaDesdePago" class="form-control"></div>
                <div class="col-6 col-md-4 col-xl-2"><label for="fechaHastaPago" class="form-label">Hasta</label><input type="date" id="fechaHastaPago" class="form-control"></div>
                <div class="col-12 col-md-4 col-xl-1"><button type="button" id="limpiarFiltrosPago" class="btn btn-outline-secondary w-100" title="Limpiar filtros" aria-label="Limpiar filtros"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></button></div>
            </div>
            <div class="form-text">Las fechas se aplican a la fecha de reserva en cobros pendientes y a la fecha de pago en el historial. Los indicadores superiores muestran todos los registros autorizados.</div>
            <div id="errorFechasPago" class="text-danger small mt-2 d-none" role="alert">La fecha final debe ser igual o posterior a la inicial.</div>
        </div>
    </section>
    <section id="pendientesPago" class="card modulo-tabla mb-4" style="scroll-margin-top: 90px;">
        <div class="modulo-tabla-encabezado">
            <div><h5 class="mb-1"><i class="bi bi-hourglass-split me-2" aria-hidden="true"></i>Reservaciones pendientes de pago</h5><p class="small text-muted mb-0">Por cobrar (importes válidos): <strong><?= $moneda($totalPendiente) ?></strong><?php if ($importesInvalidos): ?> · <?= $importesInvalidos ?> con importe no válido<?php endif; ?></p></div>
            <span id="contadorPendientesPago" class="contador-registros" aria-live="polite"><?= count($reservas) ?> registros</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover tabla-usuarios align-middle">
                <thead><tr><th>Reserva</th><th>Instalación</th><th>Cliente</th><th>Fecha reserva</th><th>Horario</th><th>Tarifa base</th><th>Total</th><th>Estado</th><th>Acción</th></tr></thead>
                <tbody>
                    <?php foreach ($reservas as $reserva):
                        $id = (int) $reserva['id_reserva']; $total = $totalesReserva[$id]; $valido = $total !== false && $total > 0;
                    ?>
                        <tr data-pago-fila="pendiente" data-busqueda="<?= $escapar('#' . $id . ' ' . $reserva['nombre_cliente'] . ' ' . $reserva['nombre_instalacion']) ?>" data-instalacion="<?= $escapar($reserva['nombre_instalacion']) ?>" data-fecha="<?= $escapar($reserva['fecha_reserva']) ?>">
                            <td class="fw-semibold">#<?= $id ?></td>
                            <td><?= $escapar($reserva['nombre_instalacion']) ?></td>
                            <td><div class="usuario-nombre"><span class="usuario-tabla-avatar"><i class="bi bi-person-fill" aria-hidden="true"></i></span><strong><?= $escapar($reserva['nombre_cliente']) ?></strong></div></td>
                            <td><?= $escapar($reserva['fecha_reserva']) ?></td>
                            <td class="text-nowrap"><?= $escapar(substr($reserva['hora_inicio'], 0, 5)) ?> - <?= $escapar(substr($reserva['hora_fin'], 0, 5)) ?></td>
                            <td class="text-nowrap"><?= $moneda($reserva['valor_tarifa']) ?> / <?= $escapar($reserva['unidad_cobro']) ?><?php if (!empty($reserva['descuento_porcentaje'])): ?><div class="small text-muted">Descuento: <?= $escapar($reserva['descuento_porcentaje']) ?>%</div><?php endif; ?></td>
                            <td class="fw-bold text-nowrap"><?php if ($valido): ?><span class="text-success"><?= $moneda($total) ?></span><?php else: ?><span class="text-danger">Importe no válido</span><?php endif; ?></td>
                            <td><span class="estado estado-pendiente">Pendiente de pago</span></td>
                            <td><?php if ($valido): ?><form class="form-cobro m-0" action="index.php?pagina=registrar_pago" method="POST" data-importe="<?= $escapar($moneda($total)) ?>"><input type="hidden" name="id_reserva" value="<?= $id ?>"><button type="submit" class="btn btn-success btn-sm text-nowrap"><i class="bi bi-cash-coin me-1" aria-hidden="true"></i>Registrar pago</button></form><?php else: ?><span class="text-muted small">No disponible</span><?php endif; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="sinPendientesPago" <?= !empty($reservas) ? 'hidden' : '' ?>><td colspan="9" class="tabla-sin-resultados"><i class="bi bi-inbox" aria-hidden="true"></i><?= empty($reservas) ? 'No existen reservaciones pendientes de pago.' : 'No se encontraron reservaciones con estos filtros.' ?></td></tr>
                </tbody>
            </table>
        </div>
    </section>
    <section class="card modulo-tabla mb-4" id="historialPago">
        <div class="modulo-tabla-encabezado">
            <div><h5 class="mb-1"><i class="bi bi-receipt-cutoff me-2" aria-hidden="true"></i>Historial de pagos</h5><p class="small text-muted mb-0">Pagos registrados, recibos y estado del movimiento financiero.</p></div>
            <span id="contadorHistorialPago" class="contador-registros" aria-live="polite"><?= $historialDisponible ? count($historial) . ' registros' : 'No disponible' ?></span>
        </div>
        <?php if ($historialDisponible): ?>
        <div class="card-body border-bottom">
            <div class="row g-3"><div class="col-md-6"><label for="filtroMetodoPago" class="form-label">Método de pago</label><select id="filtroMetodoPago" class="form-select"><option value="">Todos los métodos</option><?php foreach ($metodos as $metodo): ?><option value="<?= $escapar($metodo) ?>"><?= $escapar($metodo) ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label for="filtroEstadoPago" class="form-label">Estado del pago</label><select id="filtroEstadoPago" class="form-select"><option value="">Todos los estados</option><option value="Pagado">Pagado</option><option value="Pendiente">Pendiente</option></select></div></div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover tabla-usuarios align-middle">
                <thead><tr><th>Pago / Reserva</th><th>Cliente</th><th>Instalación</th><th>Fecha de pago</th><th>Método</th><th>Importe</th><th>Estado del pago</th><th>Recibo</th><th>Movimiento financiero</th></tr></thead>
                <tbody>
                    <?php foreach ($historial as $pago):
                        $estadoPago = $pago['estado'] ?? '';
                        $estadoMovimiento = $pago['estado_movimiento'] ?? '';
                        $clasePago = ['Pagado' => 'estado-pagado', 'Pendiente' => 'estado-pendiente'][$estadoPago] ?? 'estado-desconocido';
                        $claseMovimiento = ['Aprobado' => 'estado-activo', 'Pendiente' => 'estado-pendiente', 'Rechazado' => 'estado-rechazada'][$estadoMovimiento] ?? 'estado-desconocido';
                    ?>
                        <tr data-pago-fila="historial" data-busqueda="<?= $escapar('#' . $pago['id_pago'] . ' #' . $pago['id_reserva'] . ' ' . $pago['nombre_cliente'] . ' ' . $pago['nombre_instalacion'] . ' ' . ($pago['numero_recibo'] ?? '')) ?>" data-instalacion="<?= $escapar($pago['nombre_instalacion']) ?>" data-fecha="<?= $escapar(substr((string) $pago['fecha_pago'], 0, 10)) ?>" data-metodo="<?= $escapar($pago['metodo_pago'] ?? '') ?>" data-estado="<?= $escapar($estadoPago) ?>">
                            <td><strong>#<?= (int) $pago['id_pago'] ?></strong><div class="small text-muted">Reserva #<?= (int) $pago['id_reserva'] ?></div></td>
                            <td><div class="usuario-nombre"><span class="usuario-tabla-avatar"><i class="bi bi-person-fill" aria-hidden="true"></i></span><strong><?= $escapar($pago['nombre_cliente']) ?></strong></div></td>
                            <td><?= $escapar($pago['nombre_instalacion']) ?></td>
                            <td><?= $escapar($pago['fecha_pago'] ?? 'Sin fecha') ?></td>
                            <td><?= $escapar($pago['metodo_pago'] ?? 'Sin especificar') ?></td>
                            <td class="fw-semibold text-nowrap <?= $estadoPago === 'Pagado' ? 'text-success' : '' ?>"><?= $moneda($pago['monto']) ?></td>
                            <td><span class="estado <?= $clasePago ?>"><?= $escapar($estadoPago ?: 'Sin estado') ?></span></td>
                            <td class="text-nowrap"><?= $escapar($pago['numero_recibo'] ?? 'Sin recibo') ?></td>
                            <td><span class="estado <?= $claseMovimiento ?>"><?= $escapar($estadoMovimiento ?: 'Sin movimiento') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="sinHistorialPago" <?= !empty($historial) ? 'hidden' : '' ?>><td colspan="9" class="tabla-sin-resultados"><i class="bi bi-receipt" aria-hidden="true"></i><?= empty($historial) ? 'No existen pagos registrados para tus instalaciones.' : 'No se encontraron pagos con estos filtros.' ?></td></tr>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>
</main>
<script>
(function () {
    const buscar = document.getElementById('buscarPago');
    const instalacion = document.getElementById('filtroInstalacionPago');
    const desde = document.getElementById('fechaDesdePago');
    const hasta = document.getElementById('fechaHastaPago');
    const metodo = document.getElementById('filtroMetodoPago');
    const estado = document.getElementById('filtroEstadoPago');
    const error = document.getElementById('errorFechasPago');
    const filas = Array.from(document.querySelectorAll('[data-pago-fila]'));
    const normalizar = texto => String(texto || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    function filtrar() {
        const invalido = Boolean(desde.value && hasta.value && desde.value > hasta.value);
        error.classList.toggle('d-none', !invalido);
        const consulta = normalizar(buscar.value);
        const contadores = { pendiente: 0, historial: 0 };
        filas.forEach(fila => {
            const d = fila.dataset;
            let coincide = !invalido && (!consulta || normalizar(d.busqueda).includes(consulta)) && (!instalacion.value || d.instalacion === instalacion.value) && (!desde.value || (d.fecha && d.fecha >= desde.value)) && (!hasta.value || (d.fecha && d.fecha <= hasta.value));
            if (d.pagoFila === 'historial') {
                coincide = coincide && (!metodo || !metodo.value || d.metodo === metodo.value) && (!estado || !estado.value || d.estado === estado.value);
            }
            fila.hidden = !coincide;
            if (coincide) contadores[d.pagoFila]++;
        });
        document.getElementById('contadorPendientesPago').textContent = contadores.pendiente + ' registros';
        document.getElementById('sinPendientesPago').hidden = contadores.pendiente !== 0;
        const vacioHistorial = document.getElementById('sinHistorialPago');
        if (vacioHistorial) {
            vacioHistorial.hidden = contadores.historial !== 0;
            document.getElementById('contadorHistorialPago').textContent = contadores.historial + ' registros';
        }
    }
    buscar.addEventListener('input', filtrar);
    [instalacion, desde, hasta, metodo, estado].filter(Boolean).forEach(campo => campo.addEventListener('change', filtrar));
    document.getElementById('limpiarFiltrosPago').addEventListener('click', () => {
        [buscar, instalacion, desde, hasta, metodo, estado].filter(Boolean).forEach(campo => campo.value = '');
        filtrar();
    });
    document.querySelectorAll('.form-cobro').forEach(form => {
        form.addEventListener('submit', event => {
            if (!window.confirm('¿Confirmas que recibiste el pago en efectivo de ' + form.dataset.importe + '?')) { event.preventDefault(); return; }
            const boton = form.querySelector('button[type="submit"]');
            boton.disabled = true;
            boton.textContent = 'Registrando...';
        });
    });
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('.form-cobro button').forEach(boton => {
            if (boton.disabled) { boton.disabled = false; boton.innerHTML = '<i class="bi bi-cash-coin me-1" aria-hidden="true"></i>Registrar pago'; }
        });
    });
    filtrar();
})();
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
