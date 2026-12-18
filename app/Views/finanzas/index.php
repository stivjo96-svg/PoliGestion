<?php
$tituloPagina = 'Gestión financiera';
$paginaActivaMenu = 'finanzas';
$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos'],
    ['finanzas', 'graph-up-arrow', 'Finanzas']
];
$rutaCerrarSesion = 'index.php?pagina=logout';
$e = static function ($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8'); };
$moneda = static function ($centavos) { return '$' . number_format($centavos / 100, 2); };
$movimientos = $movimientos ?? [];
$ingresos = $egresos = $pendientes = 0;
foreach ($movimientos as $m) {
    if ($m['estado'] === 'Pendiente') { $pendientes++; }
    if ($m['estado'] !== 'Aprobado') { continue; }
    $centavos = (int)round((float)$m['monto'] * 100);
    if ($m['tipo'] === 'Ingreso') { $ingresos += $centavos; }
    elseif ($m['tipo'] === 'Egreso') { $egresos += $centavos; }
}
$indicadores = [
    ['Ingresos aprobados', $moneda($ingresos), 'activo', 'arrow-down-circle-fill'],
    ['Egresos aprobados', $moneda($egresos), 'bloqueado', 'arrow-up-circle-fill'],
    ['Saldo registrado', $moneda($ingresos - $egresos), 'total', 'wallet2'],
    ['Por aprobar', $pendientes, 'inactivo', 'clock-history']
];
$mensaje = $_SESSION['mensaje_finanzas'] ?? '';
$tipoMensaje = ($_SESSION['tipo_finanzas'] ?? '') === 'success' ? 'success' : 'danger';
unset($_SESSION['mensaje_finanzas'], $_SESSION['tipo_finanzas']);
$token = $_SESSION['csrf_finanzas'] ?? '';
$hoy = (new DateTimeImmutable('now', new DateTimeZone('America/Guayaquil')))->format('Y-m-d');
$estilosEstado = ['Aprobado' => 'estado-pagado', 'Pendiente' => 'estado-pendiente', 'Rechazado' => 'estado-rechazada'];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content usuarios-page">
    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div><h1 class="page-title"><i class="bi bi-graph-up-arrow me-2" aria-hidden="true"></i>Gestión financiera</h1><p class="page-subtitle mb-0">Control de ingresos y egresos del Polideportivo Los Ceibos</p></div>
        <a class="btn btn-success btn-nuevo" href="#nuevoMovimiento"><i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Nuevo movimiento</a>
    </section>
    <?php if ($mensaje !== ''): ?>
        <div class="alert alert-<?= $e($tipoMensaje) ?> alert-dismissible fade show" role="alert"><?= $e($mensaje) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>
    <?php endif; ?>
    <section class="row g-3 mb-3" aria-label="Indicadores financieros históricos">
        <?php foreach ($indicadores as $i): ?>
            <div class="col-12 col-sm-6 col-xl-3"><div class="usuario-indicador indicador-<?= $e($i[2]) ?>"><div class="indicador-icono"><i class="bi bi-<?= $e($i[3]) ?>" aria-hidden="true"></i></div><div class="text-break"><span><?= $e($i[0]) ?></span><h3 class="fs-4"><?= $e($i[1]) ?></h3></div></div></div>
        <?php endforeach; ?>
    </section>
    <p class="small text-muted mb-4">Indicadores históricos de todo el sistema. El saldo corresponde a ingresos menos egresos aprobados; no equivale necesariamente al efectivo disponible.</p>
    <section class="card formulario-usuario mb-4" id="nuevoMovimiento" style="scroll-margin-top:90px">
        <div class="formulario-usuario-encabezado d-flex align-items-center gap-3"><div class="formulario-usuario-icono"><i class="bi bi-journal-plus" aria-hidden="true"></i></div><div><h2 class="h5 mb-1">Registrar movimiento manual</h2><p class="text-muted small mb-0">Los cobros de reservaciones se incorporan automáticamente; no los registres otra vez.</p></div></div>
        <form action="index.php?pagina=guardar_movimiento" method="POST">
            <input type="hidden" name="csrf_finanzas" value="<?= $e($token) ?>">
            <div class="formulario-usuario-cuerpo card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label for="tipoMovimiento" class="form-label">Tipo *</label><select class="form-select" id="tipoMovimiento" name="tipo" required><option value="">Seleccionar</option><option value="Ingreso">Ingreso</option><option value="Egreso">Egreso</option></select></div>
                    <div class="col-md-6"><label for="categoriaMovimiento" class="form-label">Categoría *</label><input class="form-control" id="categoriaMovimiento" name="categoria" maxlength="80" list="categoriasFinanzas" placeholder="Ej. Mantenimiento" required><datalist id="categoriasFinanzas"><option value="Servicios básicos"><option value="Salarios"><option value="Mantenimiento"><option value="Reparaciones"><option value="Implementos deportivos"><option value="Otros ingresos"></datalist></div>
                    <div class="col-md-6"><label for="conceptoMovimiento" class="form-label">Concepto *</label><input class="form-control" id="conceptoMovimiento" name="concepto" maxlength="255" required placeholder="Descripción del movimiento"></div>
                    <div class="col-md-3"><label for="montoMovimiento" class="form-label">Monto (USD) *</label><div class="input-group"><span class="input-group-text">$</span><input type="number" class="form-control" id="montoMovimiento" name="monto" min="0.01" max="99999999.99" step="0.01" required></div></div>
                    <div class="col-md-3"><label for="fechaMovimiento" class="form-label">Fecha *</label><input type="date" class="form-control" id="fechaMovimiento" name="fecha_movimiento" value="<?= $e($hoy) ?>" max="<?= $e($hoy) ?>" required></div>
                    <div class="col-12"><label for="observacionesMovimiento" class="form-label">Observaciones</label><textarea class="form-control" id="observacionesMovimiento" name="observaciones" rows="2" maxlength="2000" placeholder="Observaciones o referencia del comprobante (opcional)"></textarea></div>
                </div>
                <div class="formulario-usuario-nota mt-3"><i class="bi bi-info-circle" aria-hidden="true"></i><span>El movimiento se registrará como pendiente hasta su aprobación.</span></div>
            </div>
            <div class="formulario-usuario-acciones"><button class="btn btn-outline-secondary" type="reset">Limpiar</button><button class="btn btn-success" type="submit"><i class="bi bi-check-circle me-2" aria-hidden="true"></i>Guardar movimiento</button></div>
        </form>
    </section>
    <section class="card modulo-filtros mb-4"><div class="card-body"><div class="row g-3 align-items-end">
        <div class="col-lg-4"><label for="buscarFinanzas" class="form-label">Buscar movimiento</label><div class="input-group"><span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span><input id="buscarFinanzas" class="form-control" placeholder="Concepto, categoría, ID o responsable"></div></div>
        <div class="col-sm-6 col-lg-2"><label for="tipoFiltroFinanzas" class="form-label">Tipo</label><select id="tipoFiltroFinanzas" class="form-select"><option value="">Todos</option><option>Ingreso</option><option>Egreso</option></select></div>
        <div class="col-sm-6 col-lg-2"><label for="estadoFiltroFinanzas" class="form-label">Estado</label><select id="estadoFiltroFinanzas" class="form-select"><option value="">Todos</option><option>Pendiente</option><option>Aprobado</option><option>Rechazado</option></select></div>
        <div class="col-sm-6 col-lg-2"><label for="desdeFinanzas" class="form-label">Desde</label><input type="date" id="desdeFinanzas" class="form-control"></div>
        <div class="col-sm-6 col-lg-2"><label for="hastaFinanzas" class="form-label">Hasta</label><input type="date" id="hastaFinanzas" class="form-control"></div>
        <div class="col-12 text-end"><button id="limpiarFinanzas" type="button" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise me-2" aria-hidden="true"></i>Limpiar filtros</button></div>
    </div></div></section>
    <section class="card modulo-tabla"><div class="modulo-tabla-encabezado"><h5 class="mb-0">Historial de movimientos</h5><span id="contadorFinanzas" class="contador-registros" aria-live="polite"><?= count($movimientos) ?> registros</span></div>
        <div class="table-responsive"><table class="table table-hover tabla-usuarios align-middle"><thead><tr><th>ID / origen</th><th>Fecha</th><th>Concepto / categoría</th><th>Tipo</th><th>Monto</th><th>Registrado por</th><th>Aprobado por</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
        <?php foreach ($movimientos as $m): ?>
            <tr class="fila-finanzas" data-tipo="<?= $e($m['tipo']) ?>" data-estado="<?= $e($m['estado']) ?>" data-fecha="<?= $e($m['fecha_movimiento']) ?>">
                <td>#<?= (int)$m['id_movimiento'] ?><small class="d-block text-muted"><?= $m['id_pago'] !== null ? 'Pago #' . (int)$m['id_pago'] : 'Manual' ?></small></td>
                <td class="text-nowrap"><?= $e($m['fecha_movimiento']) ?></td>
                <td><strong><?= $e($m['concepto']) ?></strong><small class="d-block text-muted"><?= $e($m['categoria']) ?></small><?php if (!empty($m['observaciones'])): ?><small class="d-block text-muted text-break"><?= $e($m['observaciones']) ?></small><?php endif; ?></td>
                <td><span class="<?= $m['tipo'] === 'Ingreso' ? 'text-success' : 'text-danger' ?> fw-semibold"><?= $e($m['tipo']) ?></span></td>
                <td class="fw-bold text-nowrap"><?= $e($moneda((int)round((float)$m['monto']*100))) ?></td>
                <td><?= $e($m['nombre_registrador'] ?? '—') ?></td><td><?= $e($m['nombre_aprobador'] ?? '—') ?></td>
                <td><span class="estado <?= $e($estilosEstado[$m['estado']] ?? 'estado-desconocido') ?>"><?= $e($m['estado']) ?></span></td>
                <td><?php if ($m['estado'] === 'Pendiente'): ?><div class="d-flex gap-2 flex-wrap">
                    <?php foreach (['Aprobado' => ['success','check-lg','Aprobar'], 'Rechazado' => ['outline-danger','x-lg','Rechazar']] as $estado => $accion): ?>
                        <form action="index.php?pagina=resolver_movimiento" method="POST" class="form-resolver-finanzas" data-accion="<?= $e($accion[2]) ?>" data-pago="<?= $m['id_pago'] !== null ? '1' : '0' ?>">
                            <input type="hidden" name="csrf_finanzas" value="<?= $e($token) ?>"><input type="hidden" name="id_movimiento" value="<?= (int)$m['id_movimiento'] ?>"><input type="hidden" name="nuevo_estado" value="<?= $e($estado) ?>"><button class="btn btn-<?= $e($accion[0]) ?> btn-sm text-nowrap" type="submit"><i class="bi bi-<?= $e($accion[1]) ?> me-1" aria-hidden="true"></i><?= $e($accion[2]) ?></button>
                        </form>
                    <?php endforeach; ?></div><?php else: ?><span class="text-muted small">Procesado</span><?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
        <tr id="sinFinanzas" <?= empty($movimientos) ? '' : 'hidden' ?>><td colspan="9" class="tabla-sin-resultados"><i class="bi bi-inbox" aria-hidden="true"></i>No se encontraron movimientos.</td></tr>
        </tbody></table></div>
    </section>
</main>
<script>
(() => {
    const ids = ['buscarFinanzas','tipoFiltroFinanzas','estadoFiltroFinanzas','desdeFinanzas','hastaFinanzas'];
    const [buscar,tipo,estado,desde,hasta] = ids.map(id => document.getElementById(id));
    const filas = [...document.querySelectorAll('.fila-finanzas')];
    const normalizar = texto => texto.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();
    function filtrar() {
        let n = 0;
        const termino = normalizar(buscar.value);
        filas.forEach(fila => {
            const visible = normalizar(fila.textContent).includes(termino) && (!tipo.value || fila.dataset.tipo === tipo.value) && (!estado.value || fila.dataset.estado === estado.value) && (!desde.value || fila.dataset.fecha >= desde.value) && (!hasta.value || fila.dataset.fecha <= hasta.value);
            fila.hidden = !visible;
            if (visible) n++;
        });
        document.getElementById('contadorFinanzas').textContent = n + ' de ' + filas.length + ' registros';
        document.getElementById('sinFinanzas').hidden = n !== 0;
    }
    [buscar,tipo,estado,desde,hasta].forEach(campo => campo.addEventListener('input',filtrar));
    document.getElementById('limpiarFinanzas').addEventListener('click',() => { [buscar,tipo,estado,desde,hasta].forEach(c => c.value = ''); filtrar(); });
    document.querySelectorAll('.form-resolver-finanzas').forEach(form => form.addEventListener('submit',evento => {
        const aviso = form.dataset.accion === 'Rechazar' && form.dataset.pago === '1' ? '\nEl rechazo del movimiento no anula ni devuelve el pago recibido.' : '';
        if (!window.confirm('¿' + form.dataset.accion + ' este movimiento?' + aviso)) evento.preventDefault();
    }));
    filtrar();
})();
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
