<?php

$tituloPagina = 'Gestión de instalaciones';
$paginaActivaMenu = 'instalaciones';

$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos']
];

$rutaCerrarSesion = 'index.php?pagina=logout';

$instalaciones = $instalaciones ?? [];
$escapar = static function ($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
};

$estados = [
    'Disponible' => 0,
    'En mantenimiento' => 0,
    'Fuera de servicio' => 0
];

$tipos = [];

foreach ($instalaciones as $instalacion) {
    $estado = $instalacion['estado'] ?? '';
    if (array_key_exists($estado, $estados)) {
        $estados[$estado]++;
    }
    $tipo = trim((string) ($instalacion['tipo'] ?? ''));
    if ($tipo !== '') {
        $tipos[] = $tipo;
    }
}

$tipos = array_unique($tipos);
natcasesort($tipos);

$indicadores = [
    ['Total de instalaciones', count($instalaciones), 'indicador-total', 'building'],
    ['Disponibles', $estados['Disponible'], 'indicador-activo', 'check-circle-fill'],
    ['En mantenimiento', $estados['En mantenimiento'], 'indicador-inactivo', 'tools'],
    ['Fuera de servicio', $estados['Fuera de servicio'], 'indicador-bloqueado', 'exclamation-circle-fill']
];

$clasesEstado = [
    'Disponible' => 'estado-activo',
    'En mantenimiento' => 'estado-pendiente',
    'Fuera de servicio' => 'estado-bloqueado'
];

$etiquetasTarifa = [
    'Publico general' => 'Público general',
    'Policia' => 'Policía',
    'Tercera edad' => 'Tercera edad'
];

require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';

?>

<main class="main-content usuarios-page">

    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="page-title">
                <i class="bi bi-building me-2"></i>Gestión de instalaciones
            </h1>
            <p class="page-subtitle mb-0">
                Administración de los espacios del Polideportivo Los Ceibos
            </p>
        </div>
        <a href="index.php?pagina=dashboard" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver al panel
        </a>
    </section>

    <!-- Indicadores generales (no cambian con los filtros) -->
    <section class="row g-3 mb-4">
        <?php foreach ($indicadores as $indicador): ?>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="usuario-indicador <?= $escapar($indicador[2]) ?>">
                    <div class="indicador-icono">
                        <i class="bi bi-<?= $escapar($indicador[3]) ?>" aria-hidden="true"></i>
                    </div>
                    <div>
                        <span><?= $escapar($indicador[0]) ?></span>
                        <h3><?= (int) $indicador[1] ?></h3>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- Buscador y filtros -->
    <section class="card modulo-filtros mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-4">
                    <label for="buscarInstalacion" class="form-label">Buscar instalación</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                        <input type="search" id="buscarInstalacion" class="form-control"
                               placeholder="Nombre o tipo...">
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <label for="filtroEstadoInstalacion" class="form-label">Estado</label>
                    <select id="filtroEstadoInstalacion" class="form-select">
                        <option value="">Todos los estados</option>
                        <?php foreach ($estados as $estado => $cantidad): ?>
                            <option value="<?= $escapar($estado) ?>"><?= $escapar($estado) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4 col-lg-2">
                    <label for="filtroTipoInstalacion" class="form-label">Tipo</label>
                    <select id="filtroTipoInstalacion" class="form-select">
                        <option value="">Todos los tipos</option>
                        <?php foreach ($tipos as $tipo): ?>
                            <option value="<?= $escapar($tipo) ?>"><?= $escapar($tipo) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4 col-lg-2">
                    <label for="filtroReservable" class="form-label">Reservable</label>
                    <select id="filtroReservable" class="form-select">
                        <option value="">Todas</option>
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <div class="col-12 col-lg-1">
                    <button type="button" id="limpiarInstalaciones"
                            class="btn btn-outline-secondary w-100"
                            title="Limpiar filtros" aria-label="Limpiar filtros">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="tituloInstalaciones">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="mb-0" id="tituloInstalaciones">
                <i class="bi bi-grid-fill me-2"></i>Instalaciones registradas
            </h5>
            <span id="contadorInstalaciones" class="contador-registros" aria-live="polite">
                <?= count($instalaciones) ?> de <?= count($instalaciones) ?> instalaciones
            </span>
        </div>

        <div class="row g-3" id="listaInstalaciones">

            <?php foreach ($instalaciones as $instalacion): ?>
                <?php
                $estado = (string) ($instalacion['estado'] ?? '');
                $tipo = (string) ($instalacion['tipo'] ?? '');
                $reservable = (int) ($instalacion['es_reservable'] ?? 0) === 1;
                $tarifas = $instalacion['tarifas'] ?? [];
                $claseEstado = $clasesEstado[$estado] ?? 'estado-desconocido';
                ?>

                <div class="col-12 col-md-6 col-xl-4 tarjeta-instalacion"
                     data-estado="<?= $escapar($estado) ?>"
                     data-tipo="<?= $escapar($tipo) ?>"
                     data-reservable="<?= $reservable ? '1' : '0' ?>"
                     data-busqueda="<?= $escapar(($instalacion['nombre'] ?? '') . ' ' . $tipo) ?>">

                    <article class="card h-100 overflow-hidden">
                        <div class="card-header d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <span class="text-muted small">#<?= (int) $instalacion['id_instalacion'] ?></span>
                            <span class="estado <?= $escapar($claseEstado) ?>">
                                <?= $escapar($estado !== '' ? $estado : 'Sin especificar') ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="indicador-icono indicador-total">
                                    <i class="bi bi-building" aria-hidden="true"></i>
                                </div>
                                <div class="flex-grow-1" style="min-width:0">
                                    <h5 class="mb-1 text-break"><?= $escapar($instalacion['nombre'] ?? '') ?></h5>
                                    <span class="rol-etiqueta"><?= $escapar($tipo !== '' ? $tipo : 'Sin tipo') ?></span>
                                </div>
                            </div>

                            <?php if (!empty($instalacion['descripcion'])): ?>
                                <p class="text-muted small text-break"><?= $escapar($instalacion['descripcion']) ?></p>
                            <?php endif; ?>

                            <div class="d-flex align-items-start gap-2 mb-2">
                                <i class="bi bi-rulers text-primary" aria-hidden="true"></i>
                                <div>
                                    <small class="text-muted d-block">Dimensiones</small>
                                    <?php if (($instalacion['largo'] ?? null) !== null &&
                                              ($instalacion['ancho'] ?? null) !== null): ?>
                                        <strong><?= $escapar($instalacion['largo']) ?> × <?= $escapar($instalacion['ancho']) ?> m</strong>
                                    <?php else: ?>
                                        <span class="text-muted">No especificadas</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-calendar-check text-primary" aria-hidden="true"></i>
                                <span>Reservable:</span>
                                <span class="estado <?= $reservable ? 'estado-activo' : 'estado-inactivo' ?>">
                                    <?= $reservable ? 'Sí' : 'No' ?>
                                </span>
                            </div>

                            <hr>

                            <h6 class="mb-3"><i class="bi bi-cash-stack me-2"></i>Tarifas vigentes</h6>

                            <?php if (empty($tarifas)): ?>
                                <p class="small text-muted mb-0">
                                    <?= array_key_exists('tarifas', $instalacion)
                                        ? 'No hay tarifas vigentes registradas.'
                                        : 'Información de tarifas no cargada.' ?>
                                </p>
                            <?php else: ?>
                                <?php foreach ($tarifas as $tarifa): ?>
                                    <?php $tipoUsuario = (string) ($tarifa['tipo_usuario'] ?? ''); ?>
                                    <div class="border rounded-3 p-2 mb-2">
                                        <div class="small text-muted">
                                            <?= $escapar($etiquetasTarifa[$tipoUsuario] ?? $tipoUsuario) ?>
                                        </div>
                                        <strong class="text-success fs-5">
                                            $<?= number_format((float) $tarifa['valor'], 2, ',', '.') ?>
                                        </strong>
                                        <span class="small text-muted">/ <?= $escapar($tarifa['unidad_cobro']) ?></span>
                                        <?php if (($tarifa['descuento_porcentaje'] ?? 0) > 0): ?>
                                            <div class="small text-muted">
                                                Descuento registrado: <?= $escapar($tarifa['descuento_porcentaje']) ?>%
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php if (!empty($instalacion['observaciones'])): ?>
                                <hr>
                                <small class="text-muted d-block">Observaciones</small>
                                <p class="small mb-0 text-break"><?= $escapar($instalacion['observaciones']) ?></p>
                            <?php endif; ?>
                        </div>
                    </article>

                </div>
            <?php endforeach; ?>

        </div>

        <div id="sinInstalaciones"
             class="card text-center mt-3 <?= !empty($instalaciones) ? 'd-none' : '' ?>">
            <div class="card-body tabla-sin-resultados">
                <i class="bi bi-search"></i>
                <p class="mb-0">No se encontraron instalaciones.</p>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    const buscar = document.getElementById('buscarInstalacion');
    const estado = document.getElementById('filtroEstadoInstalacion');
    const tipo = document.getElementById('filtroTipoInstalacion');
    const reservable = document.getElementById('filtroReservable');
    const limpiar = document.getElementById('limpiarInstalaciones');
    const tarjetas = document.querySelectorAll('.tarjeta-instalacion');
    const contador = document.getElementById('contadorInstalaciones');
    const vacio = document.getElementById('sinInstalaciones');

    function normalizar(texto) {
        return texto.toLowerCase().normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '').trim();
    }

    function filtrar() {
        let visibles = 0;

        tarjetas.forEach(function (tarjeta) {
            const coincide =
                normalizar(tarjeta.dataset.busqueda).includes(normalizar(buscar.value)) &&
                (!estado.value || tarjeta.dataset.estado === estado.value) &&
                (!tipo.value || tarjeta.dataset.tipo === tipo.value) &&
                (!reservable.value || tarjeta.dataset.reservable === reservable.value);

            tarjeta.classList.toggle('d-none', !coincide);
            if (coincide) visibles++;
        });

        contador.textContent = visibles + ' de ' + tarjetas.length + ' instalaciones';
        vacio.classList.toggle('d-none', visibles !== 0);
    }

    buscar.addEventListener('input', filtrar);
    estado.addEventListener('change', filtrar);
    tipo.addEventListener('change', filtrar);
    reservable.addEventListener('change', filtrar);

    limpiar.addEventListener('click', function () {
        buscar.value = '';
        estado.value = '';
        tipo.value = '';
        reservable.value = '';
        filtrar();
        buscar.focus();
    });
})();
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
