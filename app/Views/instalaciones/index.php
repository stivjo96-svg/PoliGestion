
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalaciones | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestión de instalaciones</h2>
            <p class="text-muted">
                Administración de los espacios del Polideportivo Los Ceibos
            </p>
        </div>

        <a href="index.php?pagina=dashboard" class="btn btn-secondary">
            Volver al panel
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Instalaciones registradas</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Dimensiones</th>
                            <th>Estado</th>
                            <th>Reservable</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($instalaciones)): ?>

                            <?php foreach ($instalaciones as $instalacion): ?>

                                <tr>
                                    <td>
                                        <?= (int) $instalacion['id_instalacion'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($instalacion['nombre']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($instalacion['tipo']) ?>
                                    </td>

                                    <td>
                                        <?php if (
                                            $instalacion['largo'] !== null &&
                                            $instalacion['ancho'] !== null
                                        ): ?>
                                            <?= htmlspecialchars($instalacion['largo']) ?>
                                            ×
                                            <?= htmlspecialchars($instalacion['ancho']) ?> m
                                        <?php else: ?>
                                            <span class="text-muted">No especificadas</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-success">
                                            <?= htmlspecialchars($instalacion['estado']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= $instalacion['es_reservable'] ? 'Sí' : 'No' ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No hay instalaciones registradas.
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
