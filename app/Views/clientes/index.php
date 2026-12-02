

<?php
$clientes = $clientes ?? [];

// Recuperar mensajes de confirmación
$mensaje = $_SESSION['mensaje_clientes'] ?? '';
$tipoMensaje = $_SESSION['tipo_mensaje'] ?? '';

// Limpiar mensajes para que no se repitan
unset($_SESSION['mensaje_clientes'], $_SESSION['tipo_mensaje']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid py-4 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2">Gestión de Clientes</h1>
            <p class="text-muted">
                Administración de clientes del Polideportivo Los Ceibos
            </p>
        </div>

        <a href="index.php?pagina=crear_cliente"
           class="btn btn-primary">
            + Nuevo cliente
        </a>
    </div>

    <?php if ($mensaje !== ''): ?>
        <div class="alert alert-<?= htmlspecialchars($tipoMensaje) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($mensaje) ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Listado de clientes</h5>

                <span class="badge bg-primary">
                    Total: <?= count($clientes) ?>
                </span>
            </div>

            <?php if (empty($clientes)): ?>

                <div class="alert alert-info mb-0">
                    Todavía no existen clientes registrados.
                    Utiliza el botón "Nuevo cliente" para comenzar.
                </div>

            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Cédula</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string) $cliente['id_cliente']) ?></td>
                                    <td><?= htmlspecialchars($cliente['cedula']) ?></td>
                                    <td><?= htmlspecialchars($cliente['nombres']) ?></td>
                                    <td><?= htmlspecialchars($cliente['apellidos']) ?></td>
                                    <td><?= htmlspecialchars($cliente['telefono'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($cliente['correo'] ?? '') ?></td>
                                    <td>
                                        <?php if ($cliente['estado'] === 'Activo'): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>

                                                                        <td>
                                        <a href="index.php?pagina=editar_cliente&id=<?= (int) $cliente['id_cliente'] ?>"
                                           class="btn btn-sm btn-warning">
                                            Editar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>

    <div class="mt-4">
        <a href="index.php?pagina=dashboard"
           class="btn btn-outline-secondary">
            Volver al inicio
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
