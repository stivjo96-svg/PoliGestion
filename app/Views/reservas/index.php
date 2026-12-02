
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservaciones | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestión de reservaciones</h2>
            <p class="text-muted">
                Administración de solicitudes del Polideportivo Los Ceibos
            </p>
        </div>

        <a href="index.php?pagina=dashboard" class="btn btn-secondary">
            Volver al panel
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Reservaciones registradas</h5>

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Instalación</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Hora inicio</th>
                            <th>Hora fin</th>
                            <th>Tarifa</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($reservas)): ?>

                            <?php foreach ($reservas as $reserva): ?>

                                <tr>
                                    <td>
                                        <?= (int) $reserva['id_reserva'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reserva['nombre_instalacion']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reserva['nombre_cliente']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reserva['fecha_reserva']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reserva['hora_inicio']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reserva['hora_fin']) ?>
                                    </td>

                                    <td>
                                        $<?= number_format((float) $reserva['valor_tarifa'], 2) ?>
                                    </td>

                                    <td>
                                        <?php
                                        $colores = [
                                            'Pendiente' => 'warning',
                                            'Confirmada' => 'success',
                                            'Rechazada' => 'danger',
                                            'Cancelada' => 'secondary',
                                            'Finalizada' => 'primary'
                                        ];

                                        $estado = $reserva['estado'];
                                        $color = $colores[$estado] ?? 'dark';
                                        ?>

                                        <span class="badge bg-<?= $color ?>">
                                            <?= htmlspecialchars($estado) ?>
                                        </span>
                                    </td>

<td class="text-center">

    <?php if ($estado === 'Pendiente'): ?>

        <div class="d-flex justify-content-center gap-2">

            <form action="index.php?pagina=cambiar_estado_reserva"
                  method="POST">

                <input type="hidden"
                       name="id_reserva"
                       value="<?= (int) $reserva['id_reserva'] ?>">

                <input type="hidden"
                       name="nuevo_estado"
                       value="Confirmada">

                <button type="submit"
                        class="btn btn-success btn-sm"
                        onclick="return confirm('¿Confirmar esta solicitud?');">
                    Confirmar
                </button>
            </form>

            <form action="index.php?pagina=cambiar_estado_reserva"
                  method="POST">

                <input type="hidden"
                       name="id_reserva"
                       value="<?= (int) $reserva['id_reserva'] ?>">

                <input type="hidden"
                       name="nuevo_estado"
                       value="Rechazada">

                <button type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('¿Rechazar esta solicitud?');">
                    Rechazar
                </button>
            </form>

        </div>

    <?php else: ?>

        <span class="text-muted">Sin acciones</span>

    <?php endif; ?>

</td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">-4">
                                    No hay reservaciones registradas.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

</body>
</html>
