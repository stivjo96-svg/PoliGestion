
<?php
$cliente = $cliente ?? [];

if (empty($cliente)):
?>
    <div class="container py-4">
        <div class="alert alert-danger">
            No se encontró el cliente solicitado.
        </div>
        <a href="index.php?pagina=clientes" class="btn btn-secondary">
            Volver al listado
        </a>
    </div>
<?php else: ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar cliente | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Editar información del cliente</h4>
        </div>

        <div class="card-body">

            <form action="index.php?pagina=actualizar_cliente" method="POST">

                <input type="hidden" name="id_cliente"
                       value="<?= htmlspecialchars((string) $cliente['id_cliente']) ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cédula *</label>
                        <input type="text"
                               name="cedula"
                               class="form-control"
                               maxlength="10"
                               pattern="[0-9]{10}"
                               inputmode="numeric"
                               value="<?= htmlspecialchars($cliente['cedula']) ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombres *</label>
                        <input type="text"
                               name="nombres"
                               class="form-control"
                               maxlength="100"
                               value="<?= htmlspecialchars($cliente['nombres']) ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Apellidos *</label>
                        <input type="text"
                               name="apellidos"
                               class="form-control"
                               maxlength="100"
                               value="<?= htmlspecialchars($cliente['apellidos']) ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="tel"
                               name="telefono"
                               class="form-control"
                               maxlength="15"
                               value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email"
                               name="correo"
                               class="form-control"
                               maxlength="120"
                               value="<?= htmlspecialchars($cliente['correo'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dirección</label>
                        <input type="text"
                               name="direccion"
                               class="form-control"
                               maxlength="200"
                               value="<?= htmlspecialchars($cliente['direccion'] ?? '') ?>">
                    </div>

                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Guardar cambios
                    </button>

                    <a href="index.php?pagina=clientes"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>

<?php endif; ?>
