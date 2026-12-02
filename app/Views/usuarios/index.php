
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestión de usuarios</h2>
            <p class="text-muted">Administración de cuentas de PoliGestión</p>
        </div>

        <a href="index.php?pagina=dashboard" class="btn btn-secondary">
            Volver al panel
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

        <?php if (isset($_SESSION['mensaje_usuarios'])): ?>

    <div class="alert alert-<?= htmlspecialchars($_SESSION['tipo_mensaje'] ?? 'info') ?> alert-dismissible fade show" role="alert">

        <?= htmlspecialchars($_SESSION['mensaje_usuarios']) ?>

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"></button>

    </div>

    <?php
    unset($_SESSION['mensaje_usuarios']);
    unset($_SESSION['tipo_mensaje']);
    ?>

<?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Usuarios registrados</h5>
                <a href="index.php?pagina=crear_usuario" class="btn btn-success">
                    + Nuevo usuario
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre completo</th>
                            <th>Correo</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($usuarios)): ?>

                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?= htmlspecialchars($usuario['id_usuario']) ?></td>
                                    <td><?= htmlspecialchars($usuario['nombre_completo']) ?></td>
                                    <td><?= htmlspecialchars($usuario['correo']) ?></td>
                                    <td><?= htmlspecialchars($usuario['nombre_usuario']) ?></td>
                                    <td><?= htmlspecialchars($usuario['nombre_rol']) ?></td>
                                    <td><?= htmlspecialchars($usuario['estado']) ?></td>
                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">

                                            <a href="index.php?pagina=editar_usuario&id=<?= (int) $usuario['id_usuario'] ?>"
                                            class="btn btn-primary btn-sm">
                                                Editar
                                            </a>

                                            <form method="POST" action="index.php?pagina=cambiar_estado_usuario">

                                                <input type="hidden" name="id_usuario"
                                                    value="<?= (int) $usuario['id_usuario'] ?>">

                                                <select name="estado" class="form-select form-select-sm mb-1" required>

                                                    <?php if ($usuario['estado'] === 'Activo'): ?>
                                                        <option value="Inactivo">Inactivar</option>
                                                        <option value="Bloqueado">Bloquear</option>

                                                    <?php else: ?>
                                                        <option value="Activo">Activar</option>
                                                    <?php endif; ?>

                                                </select>

                                                <button type="submit" class="btn btn-warning btn-sm"
                                                        onclick="return confirm('¿Estás seguro de que deseas cambiar el estado de esta cuenta?')">    
                                                    Cambiar estado
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
