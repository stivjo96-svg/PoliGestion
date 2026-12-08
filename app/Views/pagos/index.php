
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de pagos | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestión de pagos</h2>
            <p class="text-muted">
                Registro y control de pagos del Polideportivo Los Ceibos
            </p>
        </div>

        <a href="javascript:history.back()" class="btn btn-secondary">
            Volver
        </a>
    </div>

    <div class="card shadow-sm">
        <?php if (isset($_SESSION['mensaje_pago'])): ?>
    <div class="alert alert-<?= htmlspecialchars($_SESSION['tipo_mensaje_pago'] ?? 'info') ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['mensaje_pago']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
    <?php
    unset($_SESSION['mensaje_pago']);
    unset($_SESSION['tipo_mensaje_pago']);
    ?>
<?php endif; ?>
        <div class="card-body">

            <h5 class="mb-3">Reservaciones pendientes de pago</h5>

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Instalación</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Horario</th>
                            <th>Tarifa</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($reservas)): ?>

                            <?php foreach ($reservas as $reserva): ?>

                                <?php
                                $total = $controlador->calcularTotalReserva($reserva);
                                ?>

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
                                        -
                                        <?= htmlspecialchars($reserva['hora_fin']) ?>
                                    </td>

                                    <td>
                                        $<?= number_format((float) $reserva['valor_tarifa'], 2) ?>
                                        /
                                        <?= htmlspecialchars($reserva['unidad_cobro']) ?>
                                    </td>

                                    <td class="fw-bold">
                                        <?php if ($total !== false): ?>
                                            $<?= number_format($total, 2) ?>
                                        <?php else: ?>
                                            <span class="text-danger">
                                                Tarifa no válida
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    
<td>
    <span class="badge bg-warning text-dark">
        Pendiente de pago
    </span>
</td>

<td>
    <?php if ($total !== false && $total > 0): ?>

        <form action="index.php?pagina=registrar_pago"
              method="POST"
              onsubmit="return confirm('¿Confirmas que recibiste el pago en efectivo de $<?= number_format($total, 2) ?>?');">

            <input type="hidden"
                   name="id_reserva"
                   value="<?= (int) $reserva['id_reserva'] ?>">

            <button type="submit" class="btn btn-success btn-sm">
                Registrar pago
            </button>

        </form>

    <?php else: ?>

        <span class="text-danger">Importe no válido</span>

    <?php endif; ?>
</td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No existen reservaciones pendientes de pago.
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
