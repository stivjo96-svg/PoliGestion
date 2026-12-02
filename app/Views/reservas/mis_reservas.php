
<?php
$reservas = $reservas ?? [];

$nombreCliente = $clienteActual['nombres'] . ' ' .
                 $clienteActual['apellidos'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mis reservaciones | PoliGestión</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Mis reservaciones</h2>
            <p class="text-muted mb-0">
                Bienvenido, <?= htmlspecialchars($nombreCliente, ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>

        <a href="index.php?pagina=panel_cliente"
           class="btn btn-secondary">
            Volver al panel
        </a>
    </div>

    <?php if (isset($_SESSION['mensaje_reserva'])): ?>

        <div class="alert alert-<?= htmlspecialchars($_SESSION['tipo_mensaje_reserva'] ?? 'info', ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show">

            <?= htmlspecialchars($_SESSION['mensaje_reserva'], ENT_QUOTES, 'UTF-8') ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

        <?php
        unset($_SESSION['mensaje_reserva']);
        unset($_SESSION['tipo_mensaje_reserva']);
        ?>

    <?php endif; ?>

    <div class="card shadow-sm">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Historial de solicitudes</h5>

                <a href="index.php?pagina=solicitar_reserva"
                   class="btn btn-success">
                    Nueva solicitud
                </a>
            </div>

            <?php if (empty($reservas)): ?>

                <div class="alert alert-info text-center">
                    Todavía no tienes solicitudes de reservación.
                    <br>
                    Puedes crear tu primera solicitud utilizando el botón
                    Nueva solicitud.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>Instalación</th>
                                <th>Fecha</th>
                                <th class="text-center">Acciones</th>
                                <th>Horario</th>
                                <th>Tarifa</th>
                                <th>Estado</th>
                                <th>Fecha de solicitud</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($reservas as $reserva): ?>

                                <?php
                                $estado = $reserva['estado'];

                                $claseEstado = match ($estado) {
                                    'Pendiente' => 'bg-warning text-dark',
                                    'Confirmada' => 'bg-success',
                                    'Rechazada' => 'bg-danger',
                                    'Cancelada' => 'bg-secondary',
                                    'Completada' => 'bg-primary',
                                    default => 'bg-dark'
                                };
                                ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($reserva['nombre_instalacion'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reserva['fecha_reserva'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(substr($reserva['hora_inicio'], 0, 5), ENT_QUOTES, 'UTF-8') ?>
                                        -
                                        <?= htmlspecialchars(substr($reserva['hora_fin'], 0, 5), ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        $<?= number_format((float) $reserva['valor_tarifa'], 2) ?>
                                        /
                                        <?= htmlspecialchars($reserva['unidad_cobro'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= $claseEstado ?>">
                                            <?= htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reserva['fecha_solicitud'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

<td class="text-center">

    <?php if (in_array($estado, ['Pendiente', 'Confirmada'], true)): ?>

        <a href="index.php?pagina=editar_reserva_cliente&id_reserva=<?= (int) $reserva['id_reserva'] ?>"
           class="btn btn-warning btn-sm">
            <i class="bi bi-pencil-square"></i>
            Modificar
        </a>


<form action="index.php?pagina=cancelar_reserva_cliente"
      method="POST"
      class="d-inline">

    <input type="hidden"
           name="id_reserva"
           value="<?= (int) $reserva['id_reserva'] ?>">

    <button type="submit"
            class="btn btn-danger btn-sm"
            onclick="return confirm('¿Estás seguro de que deseas cancelar esta reservación?');">
        Cancelar
    </button>

</form>


    <?php else: ?>

        <span class="text-muted">No disponible</span>

    <?php endif; ?>

</td>


                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
