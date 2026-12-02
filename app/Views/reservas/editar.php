
<?php
$fechaActual = date('Y-m-d');

$estado = $reservaEditar['estado'];

if (!in_array($estado, ['Pendiente', 'Confirmada'], true)) {
    header('Location: index.php?pagina=mis_reservas');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar reservación | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm mx-auto" style="max-width: 750px;">

        <div class="card-header bg-warning">
            <h4 class="mb-0">Modificar reservación</h4>
        </div>

        <div class="card-body p-4">

            <div class="alert alert-info">
                Al modificar tu reservación, esta volverá a estado
                <strong>Pendiente</strong> y deberá ser aprobada nuevamente
                por la administración.
            </div>

            <form action="index.php?pagina=modificar_reserva_cliente"
                  method="POST">

                <input type="hidden"
                       name="id_reserva"
                       value="<?= (int) $reservaEditar['id_reserva'] ?>">

                <div class="mb-3">
                    <label class="form-label">Instalación</label>

                    <select name="id_instalacion"
                            id="id_instalacion"
                            class="form-select"
                            required>

                        <?php foreach ($instalaciones as $instalacion): ?>
                            <option
                                value="<?= (int) $instalacion['id_instalacion'] ?>"
                                <?= (int) $instalacion['id_instalacion'] === (int) $reservaEditar['id_instalacion'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($instalacion['nombre'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tarifa</label>

                    <select name="id_tarifa"
                            id="id_tarifa"
                            class="form-select"
                            required>

                        <?php foreach ($tarifas as $tarifa): ?>
                            <option
                                value="<?= (int) $tarifa['id_tarifa'] ?>"
                                <?= (int) $tarifa['id_tarifa'] === (int) $reservaEditar['id_tarifa'] ? 'selected' : '' ?>>
                                $<?= number_format((float) $tarifa['valor'], 2) ?>
                                / <?= htmlspecialchars($tarifa['unidad_cobro'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha</label>

                    <input type="date"
                           name="fecha_reserva"
                           class="form-control"
                           min="<?= $fechaActual ?>"
                           value="<?= htmlspecialchars($reservaEditar['fecha_reserva'], ENT_QUOTES, 'UTF-8') ?>"
                           required>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora de inicio</label>

                        <input type="time"
                               name="hora_inicio"
                               class="form-control"
                               value="<?= htmlspecialchars(substr($reservaEditar['hora_inicio'], 0, 5), ENT_QUOTES, 'UTF-8') ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora de finalización</label>

                        <input type="time"
                               name="hora_fin"
                               class="form-control"
                               value="<?= htmlspecialchars(substr($reservaEditar['hora_fin'], 0, 5), ENT_QUOTES, 'UTF-8') ?>"
                               required>
                    </div>

                </div>

                <div class="mb-4">
                    <label class="form-label">Observaciones</label>

                    <textarea name="observaciones"
                              class="form-control"
                              rows="3"><?= htmlspecialchars($reservaEditar['observaciones'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="d-flex justify-content-between">

                    <a href="index.php?pagina=mis_reservas"
                       class="btn btn-secondary">
                        Volver
                    </a>

                    <button type="submit" class="btn btn-warning">
                        Enviar modificación
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const instalacion = document.getElementById('id_instalacion');
    const tarifa = document.getElementById('id_tarifa');

    instalacion.addEventListener('change', function () {

        const idInstalacion = this.value;

        tarifa.innerHTML = '<option value="">Cargando tarifas...</option>';

        fetch('index.php?pagina=obtener_tarifas_cliente&id_instalacion=' + idInstalacion)
            .then(response => {
                if (!response.ok) {
                    throw new Error('No se pudieron consultar las tarifas.');
                }
                return response.json();
            })
            .then(tarifas => {

                tarifa.innerHTML = '';

                if (tarifas.length === 0) {
                    tarifa.innerHTML = '<option value="">No hay tarifas disponibles</option>';
                    return;
                }

                tarifas.forEach(item => {

                    const opcion = document.createElement('option');

                    opcion.value = item.id_tarifa;
                    opcion.textContent =
                        '$' + parseFloat(item.valor).toFixed(2) +
                        ' / ' + item.unidad_cobro;

                    tarifa.appendChild(opcion);
                });

            })
            .catch(error => {
                tarifa.innerHTML = '<option value="">Error al cargar tarifas</option>';
                console.error(error);
            });

    });

});
</script>
</body>
</html>


</body>
</html>
