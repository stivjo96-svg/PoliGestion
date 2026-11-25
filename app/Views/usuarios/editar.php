
<?php
$usuario = $usuario ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="mb-4">
        <h2>Editar usuario</h2>
        <p class="text-muted">Modificar los datos de una cuenta de PoliGestión</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form method="POST" action="index.php?pagina=actualizar_usuario">

                <input type="hidden" name="id_usuario"
                        value="<?= htmlspecialchars($usuario['id_usuario'] ?? '') ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="nombre_completo"
                                class="form-control"
                                value="<?= htmlspecialchars($usuario['nombre_completo'] ?? '') ?>"
                                required maxlength="150">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo"
                                class="form-control"
                                value="<?= htmlspecialchars($usuario['correo'] ?? '') ?>"
                                required maxlength="120">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre de usuario</label>
                        <input type="text" name="nombre_usuario"
                                class="form-control"
                                value="<?= htmlspecialchars($usuario['nombre_usuario'] ?? '') ?>"
                                required maxlength="50">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rol del usuario</label>
                        <select name="id_rol" class="form-select" required>
                            <option value="1" <?= (int)($usuario['id_rol'] ?? 0) === 1 ? 'selected' : '' ?>>Administrador</option>
                            <option value="2" <?= (int)($usuario['id_rol'] ?? 0) === 2 ? 'selected' : '' ?>>Cuidador</option>
                            <option value="3" <?= (int)($usuario['id_rol'] ?? 0) === 3 ? 'selected' : '' ?>>Presidente Club de Vóley</option>
                            <option value="4" <?= (int)($usuario['id_rol'] ?? 0) === 4 ? 'selected' : '' ?>>Cliente</option>
                        </select>
                    </div>

                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Guardar cambios
                    </button>

                    <a href="index.php?pagina=usuarios"
                        class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
