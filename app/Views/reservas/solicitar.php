
<?php
$instalaciones = $instalaciones ?? [];
$nombreCliente = $clienteActual['nombres'] . ' ' .
                 $clienteActual['apellidos'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar reservación | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="mb-4">
        <h2>Nueva solicitud de reservación</h2>
        <p class="text-muted">
            Solicita el uso de las instalaciones del Polideportivo Los Ceibos.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h5 class="mb-3">Datos del solicitante</h5>

            <div class="alert alert-success">
                <strong>Cliente:</strong>
                <?= htmlspecialchars($nombreCliente, ENT_QUOTES, 'UTF-8') ?>
                <br>

                <strong>Cédula:</strong>
                <?= htmlspecialchars($clienteActual['cedula'], ENT_QUOTES, 'UTF-8') ?>
            </div>

            <form method="POST"
                  action="index.php?pagina=guardar_solicitud_cliente"
                  id="formularioSolicitud">

                <h5 class="mb-3">Datos de la reservación</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="id_instalacion" class="form-label">
                            Instalación
                        </label>

                        <select class="form-select"
                                name="id_instalacion"
                                id="id_instalacion"
                                required>

                            <option value="">Seleccione una instalación</option>

                            <?php foreach ($instalaciones as $instalacion): ?>
                                <option value="<?= (int) $instalacion['id_instalacion'] ?>">
                                    <?= htmlspecialchars($instalacion['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_tarifa" class="form-label">
                            Tarifa
                        </label>

                        <select class="form-select"
                                name="id_tarifa"
                                id="id_tarifa"
                                required
                                disabled>

                            <option value="">
                                Primero seleccione una instalación
                            </option>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="fecha_reserva" class="form-label">
                            Fecha de reservación
                        </label>

                        <input type="date"
                               class="form-control"
                               name="fecha_reserva"
                               id="fecha_reserva"
                               min="<?= date('Y-m-d') ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="hora_inicio" class="form-label">
                            Hora de inicio
                        </label>

                        <input type="time"
                               class="form-control"
                               name="hora_inicio"
                               id="hora_inicio"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="hora_fin" class="form-label">
                            Hora de finalización
                        </label>

                        <input type="time"
                               class="form-control"
                               name="hora_fin"
                               id="hora_fin"
                               required>
                    </div>

                    <div class="col-12 mb-4">
                        <label for="observaciones" class="form-label">
                            Observaciones
                        </label>

                        <textarea class="form-control"
                                  name="observaciones"
                                  id="observaciones"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Ingrese alguna observación (opcional)"></textarea>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="index.php?pagina=panel_cliente"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-success">
                        Enviar solicitud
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
            'index.php?pagina=obtener_tarifas_cliente&id_instalacion=' +
            encodeURIComponent(idInstalacion)
        );

        if (!respuesta.ok) {
            throw new Error('No se pudieron consultar las tarifas.');
        }

        const tarifas = await respuesta.json();

        tarifaSelect.innerHTML =
            '<option value="">Seleccione una tarifa</option>';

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

        if (tarifas.length > 0) {
            tarifaSelect.disabled = false;
        }

    } catch (error) {

        tarifaSelect.innerHTML =
            '<option value="">Error al cargar las tarifas</option>';

        console.error(error);

    }

});
</script>

</body>
</html>
