<?php
$tituloPagina = 'Nueva reservación';
$paginaActivaMenu = 'reservas';
$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos']
];
$esCuidador = (int) ($_SESSION['id_rol'] ?? 0) === 2;
$rutaVolver = $esCuidador ? 'clientes' : 'reservas';
if ($esCuidador) {
    $paginaActivaMenu = 'crear_reserva';
    $opcionesMenu = [
        ['clientes', 'person-vcard-fill', 'Clientes'],
        ['crear_reserva', 'calendar-plus', 'Nueva reservación'],
        ['pagos', 'cash-stack', 'Pagos']
    ];
}
$clientes = $clientes ?? [];
$rutaCerrarSesion = 'index.php?pagina=logout';
$escapar = static function ($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); };
$instalaciones = $instalaciones ?? [];
$fechaActual = (new DateTimeImmutable('now', new DateTimeZone('America/Guayaquil')))->format('Y-m-d');
$reservaEditar = [];
$instalacionActual = 0;
$instalacionDisponible = false;
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content usuarios-page reservas-page">
    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div><h1 class="page-title"><i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Nueva reservación</h1><p class="page-subtitle mb-0">Registro de reservaciones del Polideportivo Los Ceibos</p></div>
        <a href="index.php?pagina=<?= $escapar($rutaVolver) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Volver al listado</a>
    </section>
    <section class="card formulario-usuario">
        <div class="card-header formulario-usuario-encabezado"><div class="formulario-usuario-icono"><i class="bi bi-calendar-plus" aria-hidden="true"></i></div><div><h2 class="h5 mb-1">Datos de la reservación</h2><p class="text-muted small mb-0">Los campos marcados con * son obligatorios.</p></div></div>
        <form method="POST" action="index.php?pagina=guardar_reserva" id="formularioReserva">
            <div class="card-body formulario-usuario-cuerpo">
                <?php if (empty($clientes)): ?><div class="alert alert-warning">No existen clientes registrados. Registra un cliente antes de crear una reservación.</div><?php endif; ?>
                <?php if (empty($instalaciones)): ?><div class="alert alert-warning">No existen instalaciones disponibles para reservar.</div><?php endif; ?>
                <div class="row g-4">
                    <div class="col-md-6"><label for="id_cliente" class="form-label">Cliente <span class="text-danger">*</span></label><div class="input-group"><span class="input-group-text"><i class="bi bi-person-fill" aria-hidden="true"></i></span><select class="form-select" id="id_cliente" name="id_cliente" required><option value="">Seleccione un cliente</option><?php foreach ($clientes as $cliente): ?><option value="<?= (int) $cliente['id_cliente'] ?>"><?= $escapar($cliente['nombres'] . ' ' . $cliente['apellidos'] . ' - ' . $cliente['cedula']) ?></option><?php endforeach; ?></select></div></div>
                    <div class="col-md-6"><label for="id_instalacion" class="form-label">Instalación <span class="text-danger">*</span></label><div class="input-group"><span class="input-group-text"><i class="bi bi-building" aria-hidden="true"></i></span><select class="form-select" name="id_instalacion" id="id_instalacion" required><option value="">Seleccione una instalación</option><?php foreach ($instalaciones as $instalacion): ?><option value="<?= (int) $instalacion['id_instalacion'] ?>" <?= (int) $instalacion['id_instalacion'] === $instalacionActual ? 'selected' : '' ?>><?= $escapar($instalacion['nombre']) ?></option><?php endforeach; ?></select></div></div>
                    <div class="col-md-6"><label for="id_tarifa" class="form-label">Tarifa <span class="text-danger">*</span></label><div class="input-group"><span class="input-group-text"><i class="bi bi-cash-stack" aria-hidden="true"></i></span><select name="id_tarifa" id="id_tarifa" class="form-select" required disabled>
                        <option value="">Primero seleccione una instalación</option>
                    </select></div><div class="form-text" id="ayudaTarifa" aria-live="polite">Seleccione la tarifa correspondiente.</div></div>
                    <div class="col-md-6"><label for="fecha_reserva" class="form-label">Fecha de reservación <span class="text-danger">*</span></label><div class="input-group"><span class="input-group-text"><i class="bi bi-calendar3" aria-hidden="true"></i></span><input type="date" id="fecha_reserva" name="fecha_reserva" class="form-control" min="<?= $escapar($fechaActual) ?>" value="<?= $escapar($reservaEditar['fecha_reserva'] ?? '') ?>" required></div></div>
                    <div class="col-md-6"><label for="hora_inicio" class="form-label">Hora de inicio <span class="text-danger">*</span></label><div class="input-group"><span class="input-group-text"><i class="bi bi-clock" aria-hidden="true"></i></span><input type="time" id="hora_inicio" name="hora_inicio" class="form-control" value="<?= $escapar(substr($reservaEditar['hora_inicio'] ?? '', 0, 5)) ?>" required></div></div>
                    <div class="col-md-6"><label for="hora_fin" class="form-label">Hora de finalización <span class="text-danger">*</span></label><div class="input-group"><span class="input-group-text"><i class="bi bi-clock-history" aria-hidden="true"></i></span><input type="time" id="hora_fin" name="hora_fin" class="form-control" value="<?= $escapar(substr($reservaEditar['hora_fin'] ?? '', 0, 5)) ?>" required></div><div class="form-text">Debe ser posterior a la hora de inicio.</div></div>
                    <div class="col-12"><label for="observaciones" class="form-label">Observaciones</label><div class="input-group"><span class="input-group-text"><i class="bi bi-chat-left-text" aria-hidden="true"></i></span><textarea class="form-control" id="observaciones" name="observaciones" rows="3" placeholder="Ingrese alguna observación (opcional)"><?= $escapar($reservaEditar['observaciones'] ?? '') ?></textarea></div></div>
                </div>
                <div class="formulario-usuario-nota mt-4"><i class="bi bi-info-circle-fill" aria-hidden="true"></i><span>Verifica la instalación, la fecha, el horario y la tarifa antes de enviar la reservación. La solicitud quedará pendiente de aprobación.</span></div>
            </div>
            <div class="formulario-usuario-acciones"><a href="index.php?pagina=<?= $escapar($rutaVolver) ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-2" aria-hidden="true"></i>Cancelar</a>
                <button type="submit" id="guardarReserva" class="btn btn-success" <?= (empty($clientes) || empty($instalaciones)) ? 'disabled' : '' ?>><i class="bi bi-check-lg me-2" aria-hidden="true"></i>Registrar reservación</button>
            </div>
        </form>
    </section>
</main>
<script>
(function () {
    const form = document.getElementById('formularioReserva');
    const instalacion = document.getElementById('id_instalacion');
    const tarifa = document.getElementById('id_tarifa');
    const inicio = document.getElementById('hora_inicio'), fin = document.getElementById('hora_fin');
    const guardar = document.getElementById('guardarReserva');
    const ayuda = document.getElementById('ayudaTarifa');
    const sinDatos = guardar.disabled;
    let solicitud = 0;
    function actualizarBoton() { guardar.disabled = sinDatos || tarifa.disabled; }
    function validarHoras() { fin.setCustomValidity(inicio.value && fin.value && fin.value <= inicio.value ? 'La hora de finalización debe ser posterior a la hora de inicio.' : ''); }
    function reiniciarTarifa(texto) { tarifa.replaceChildren(new Option(texto, '')); tarifa.disabled = true; actualizarBoton(); }
    instalacion.addEventListener('change', async function () {
        const turno = ++solicitud;
        const id = instalacion.value;
        ayuda.textContent = 'Seleccione la tarifa correspondiente.';
        reiniciarTarifa(id ? 'Cargando tarifas...' : 'Primero seleccione una instalación');
        if (!id) return;
        try {
            const respuesta = await fetch('index.php?pagina=obtener_tarifas&id_instalacion=' + encodeURIComponent(id));
            if (!respuesta.ok) throw new Error('No se pudieron consultar las tarifas.');
            const tarifas = await respuesta.json();
            if (turno !== solicitud) return;
            if (!Array.isArray(tarifas)) throw new Error('Respuesta inválida');
            if (!tarifas.length) { reiniciarTarifa('No hay tarifas disponibles'); return; }
            tarifa.replaceChildren(new Option('Seleccione una tarifa', ''));
            tarifas.forEach(item => tarifa.add(new Option((item.tipo_usuario ? item.tipo_usuario + ' - ' : '') + '$' + Number(item.valor).toFixed(2) + ' / ' + item.unidad_cobro, item.id_tarifa)));
            tarifa.disabled = false;
            actualizarBoton();
        } catch (error) {
            if (turno !== solicitud) return;
            reiniciarTarifa('Error al cargar tarifas');
            ayuda.textContent = 'Intenta seleccionar nuevamente la instalación.';
            console.error(error);
        }
    });
    inicio.addEventListener('input', validarHoras);
    fin.addEventListener('input', validarHoras);
    form.addEventListener('submit', function (evento) {
        validarHoras();
        if (tarifa.disabled || !tarifa.value || !form.checkValidity()) { evento.preventDefault(); form.reportValidity(); }
    });
    actualizarBoton();
    validarHoras();
})();
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
