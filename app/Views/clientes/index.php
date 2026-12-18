<?php
$tituloPagina = 'Gestión de clientes';
$clientes = $clientes ?? [];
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
$totalClientes = count($clientes);
$totalActivos = 0;
$totalInactivos = 0;
foreach ($clientes as $cliente) {
    if ($cliente['estado'] === 'Activo') { $totalActivos++; }
    elseif ($cliente['estado'] === 'Inactivo') { $totalInactivos++; }
}
$indicadores = [
    ['Total de clientes', $totalClientes, 'total', 'people-fill'],
    ['Clientes activos', $totalActivos, 'activo', 'person-check-fill'],
    ['Clientes inactivos', $totalInactivos, 'inactivo', 'person-dash-fill']
];
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<main class="main-content usuarios-page clientes-page">
    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="page-title"><i class="bi bi-person-vcard-fill me-2" aria-hidden="true"></i>Gestión de clientes</h1>
            <p class="page-subtitle mb-0">Administración de clientes del Polideportivo Los Ceibos</p>
        </div>
        <a href="index.php?pagina=crear_cliente" class="btn btn-success btn-nuevo">
            <i class="bi bi-person-plus-fill me-2" aria-hidden="true"></i>Nuevo cliente
        </a>
    </section>
    <?php if ($mensaje !== ''): ?>
        <div class="alert alert-<?= $escapar($tipoMensaje) ?> alert-dismissible fade show" role="alert">
            <?= $escapar($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <section class="row g-3 mb-4" aria-label="Indicadores de clientes">
        <?php foreach ($indicadores as $indicador): ?>
            <div class="col-12 col-md-4">
                <div class="usuario-indicador indicador-<?= $escapar($indicador[2]) ?>">
                    <div class="indicador-icono"><i class="bi bi-<?= $escapar($indicador[3]) ?>" aria-hidden="true"></i></div>
                    <div><span><?= $escapar($indicador[0]) ?></span><h3><?= (int) $indicador[1] ?></h3></div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="card modulo-filtros mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-lg-7">
                    <label for="buscarCliente" class="form-label">Buscar cliente</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                        <input type="search" id="buscarCliente" class="form-control" placeholder="Cédula, nombre, teléfono o correo...">
                    </div>
                </div>
                <div class="col-lg-4">
                    <label for="filtroEstadoCliente" class="form-label">Estado</label>
                    <select id="filtroEstadoCliente" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
                <div class="col-lg-1">
                    <button type="button" id="limpiarFiltrosCliente" class="btn btn-outline-secondary w-100" title="Limpiar filtros" aria-label="Limpiar filtros"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
    </section>

    <section class="card modulo-tabla">
        <div class="card-header modulo-tabla-encabezado">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2" aria-hidden="true"></i>Clientes registrados</h5>
            <span class="contador-registros" id="contadorClientes" aria-live="polite"><?= $totalClientes ?> de <?= $totalClientes ?> clientes</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle tabla-usuarios" id="tablaClientes">
                    <thead><tr><th>ID</th><th>Cédula</th><th>Nombre completo</th><th>Teléfono</th><th>Correo</th><th>Estado</th><th>Acciones</th></tr></thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                            <?php
                            $estadoCliente = $cliente['estado'] ?? '';
                            $claseEstado = ['Activo' => 'estado-activo', 'Inactivo' => 'estado-inactivo'][$estadoCliente] ?? 'estado-desconocido';
                            $nombreCliente = trim(($cliente['nombres'] ?? '') . ' ' . ($cliente['apellidos'] ?? ''));
                            ?>
                            <tr class="fila-cliente" data-estado="<?= $escapar($estadoCliente) ?>" data-busqueda="<?= $escapar(implode(' ', [$cliente['cedula'] ?? '', $nombreCliente, $cliente['telefono'] ?? '', $cliente['correo'] ?? ''])) ?>">
                                <td><span class="text-muted">#<?= (int) $cliente['id_cliente'] ?></span></td>
                                <td><?= $escapar($cliente['cedula']) ?></td>
                                <td><div class="usuario-nombre"><div class="usuario-tabla-avatar"><i class="bi bi-person-fill" aria-hidden="true"></i></div><strong><?= $escapar($nombreCliente) ?></strong></div></td>
                                <td><?= $escapar($cliente['telefono'] ?? '') ?></td>
                                <td><?= $escapar($cliente['correo'] ?? '') ?></td>
                                <td><span class="estado <?= $claseEstado ?>"><?= $escapar($estadoCliente) ?></span></td>
                                <td><a href="index.php?pagina=editar_cliente&amp;id=<?= (int) $cliente['id_cliente'] ?>" class="btn btn-editar btn-sm" title="Editar cliente" aria-label="Editar cliente"><i class="bi bi-pencil-square" aria-hidden="true"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="sinResultadosCliente" <?= $totalClientes > 0 ? 'hidden' : '' ?>>
                            <td colspan="7" class="tabla-sin-resultados"><i class="bi bi-person-x" aria-hidden="true"></i><p class="mb-0"><?= $totalClientes === 0 ? 'Todavía no existen clientes registrados. Utiliza Nuevo cliente para comenzar.' : 'No se encontraron clientes.' ?></p></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buscar = document.getElementById('buscarCliente');
    const estado = document.getElementById('filtroEstadoCliente');
    const filas = document.querySelectorAll('.fila-cliente');
    const sinResultados = document.getElementById('sinResultadosCliente');
    const contador = document.getElementById('contadorClientes');
    function normalizar(texto) {
        return texto.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    }
    function filtrar() {
        const texto = normalizar(buscar.value);
        let visibles = 0;
        filas.forEach(function (fila) {
            const coincide = normalizar(fila.dataset.busqueda).includes(texto) && (!estado.value || estado.value === fila.dataset.estado);
            fila.hidden = !coincide;
            if (coincide) visibles++;
        });
        sinResultados.hidden = visibles !== 0;
        contador.textContent = visibles + ' de ' + filas.length + ' clientes';
    }
    buscar.addEventListener('input', filtrar);
    estado.addEventListener('change', filtrar);
    document.getElementById('limpiarFiltrosCliente').addEventListener('click', function () {
        buscar.value = '';
        estado.value = '';
        filtrar();
        buscar.focus();
    });
    filtrar();
});
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
