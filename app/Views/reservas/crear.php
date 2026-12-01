
<?php
$clientes = $clientes ?? [];
$instalaciones = $instalaciones ?? [];

$sinClientes = empty($clientes);
$sinInstalaciones = empty($instalaciones);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nueva reservación | PoliGestión</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Nueva reservación</h2>
            <p class="text-muted">
                Registro de reservaciones del Polideportivo Los Ceibos
            </p>
        </div>

        <a href="index.php?pagina=reservas" class="btn btn-secondary">
            Volver a reservaciones
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h5 class="mb-4">Datos de la reservación</h5>

            <?php if ($sinClientes): ?>
                <div class="alert alert-warning">
                    No existen clientes registrados.
                    Primero debes registrar un cliente para poder crear
                    una reservación.
                </div>
            <?php endif; ?>

            <?php if ($sinInstalaciones): ?>
                <div class="alert alert-warning">
                    No existen instalaciones disponibles para reservar.
                </div>
            <?php endif; ?>

            <form
                method="POST"
                action="index.php?pagina=guardar_reserva"
                id="formularioReserva"
            >

                <div class="row">

                    <!-- CLIENTE -->
                    <div class="col-md-6 mb-3">

                        <label for="id_cliente" class="form-label">
                            Cliente
                        </label>

                        <select
                            class="form-select"
                            name="id_cliente"
                            id="id_cliente"
                            required
                        >
                            <option value="">Seleccione un cliente</option>

                            <?php foreach ($clientes as $cliente): ?>

                                <option value="<?= (int) $cliente['id_cliente'] ?>">
                                    <?= htmlspecialchars(
                                        $cliente['nombres'] . ' ' .
                                        $cliente['apellidos'] . ' - ' .
                                        $cliente['cedula']
                                    ) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- INSTALACIÓN -->
                    <div class="col-md-6 mb-3">

                        <label for="id_instalacion" class="form-label">
                            Instalación
                        </label>

                        <select
                            class="form-select"
                            name="id_instalacion"
                            id="id_instalacion"
                            required
                        >
                            <option value="">Seleccione una instalación</option>

                            <?php foreach ($instalaciones as $instalacion): ?>

                                <option value="<?= (int) $instalacion['id_instalacion'] ?>">
                                    <?= htmlspecialchars($instalacion['nombre']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- TARIFA -->
                    <div class="col-md-6 mb-3">

                        <label for="id_tarifa" class="form-label">
                            Tarifa
                        </label>

                        <select
                            class="form-select"
                            name="id_tarifa"
                            id="id_tarifa"
                            required
                            disabled
                        >
                            <option value="">
                                Primero seleccione una instalación
                            </option>
                        </select>

                    </div>

                    <!-- FECHA -->
                    <div class="col-md-6 mb-3">

                        <label for="fecha_reserva" class="form-label">
                            Fecha de reservación
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            name="fecha_reserva"
                            id="fecha_reserva"
                            required
                        >

                    </div>

                    <!-- HORA INICIO -->
                    <div class="col-md-6 mb-3">

                        <label for="hora_inicio" class="form-label">
                            Hora de inicio
                        </label>

                        <input
                            type="time"
                            class="form-control"
                            name="hora_inicio"
                            id="hora_inicio"
                            required
                        >

                    </div>

                    <!-- HORA FIN -->
                    <div class="col-md-6 mb-3">

                        <label for="hora_fin" class="form-label">
                            Hora de finalización
                        </label>

                        <input
                            type="time"
                            class="form-control"
                            name="hora_fin"
                            id="hora_fin"
                            required
                        >

                    </div>

                    <!-- OBSERVACIONES -->
                    <div class="col-12 mb-4">

                        <label for="observaciones" class="form-label">
                            Observaciones
                        </label>

                        <textarea
                            class="form-control"
                            name="observaciones"
                            id="observaciones"
                            rows="3"
                            placeholder="Ingrese alguna observación (opcional)"
                        ></textarea>

                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a
                        href="index.php?pagina=reservas"
                        class="btn btn-secondary"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                        <?= ($sinClientes || $sinInstalaciones) ? 'disabled' : '' ?>
                    >
                        Registrar reservación
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>

const instalacionSelect = document.getElementById('id_instalacion');
const tarifaSelect = document.getElementById('id_tarifa');

instalacionSelect.addEventListener('change', async function () {

    const idInstalacion = this.value;

    tarifaSelect.innerHTML =
        '<option value="">Cargando tarifas...</option>';

    tarifaSelect.disabled = true;

    if (!idInstalacion) {
        tarifaSelect.innerHTML =
            '<option value="">Primero seleccione una instalación</option>';
        return;
    }

    try {

        const respuesta = await fetch(
            'index.php?pagina=obtener_tarifas&id_instalacion=' +
            encodeURIComponent(idInstalacion)
        );

        if (!respuesta.ok) {
            throw new Error('No se pudieron consultar las tarifas.');
        }

        const tarifas = await respuesta.json();

        tarifaSelect.innerHTML =
            '<option value="">Seleccione una tarifa</option>';

        if (tarifas.length === 0) {

            tarifaSelect.innerHTML =
                '<option value="">No existen tarifas para esta instalación</option>';

            return;
        }

        tarifas.forEach(function (tarifa) {

            const opcion = document.createElement('option');

            opcion.value = tarifa.id_tarifa;

            opcion.textContent =
                tarifa.tipo_usuario +
                ' - $' +
                Number(tarifa.valor).toFixed(2) +
                ' / ' +
                tarifa.unidad_cobro;

            tarifaSelect.appendChild(opcion);

        });

        tarifaSelect.disabled = false;

    } catch (error) {

        tarifaSelect.innerHTML =
            '<option value="">Error al cargar las tarifas</option>';

        console.error(error);

    }

});

</script>

</body>
</html>
