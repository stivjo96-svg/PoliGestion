
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo usuario | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="mb-4">
        <h2>Registrar nuevo usuario</h2>
        <p class="text-muted">Crear una cuenta en PoliGestión</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form method="POST" action="index.php?pagina=guardar_usuario">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="nombre_completo"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre de usuario</label>
                        <input type="text" name="nombre_usuario"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="clave"
                               class="form-control" minlength="8" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rol del usuario</label>
                        <select name="id_rol" class="form-select" required>
                            <option value="">Seleccione un rol</option>
                            <option value="1">Administrador</option>
                            <option value="2">Cuidador</option>
                            <option value="3">Presidente Club de Vóley</option>
                            <option value="4">Cliente</option>
                        </select>
                    </div>

                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Guardar usuario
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
