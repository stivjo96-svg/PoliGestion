
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar cliente | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2">Registrar nuevo cliente</h1>
            <p class="text-muted">
                Registro de clientes del Polideportivo Los Ceibos
            </p>
        </div>

        <a href="index.php?pagina=clientes"
           class="btn btn-outline-secondary">
            Volver a clientes
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h5 class="mb-4">Datos personales del cliente</h5>

            <form action="index.php?pagina=guardar_cliente" method="POST">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="cedula" class="form-label">
                            Cédula *
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="cedula"
                            name="cedula"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            inputmode="numeric"
                            required
                        >
                        <div class="form-text">
                            Ingrese los 10 dígitos de la cédula.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="nombres" class="form-label">
                            Nombres *
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="nombres"
                            name="nombres"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="apellidos" class="form-label">
                            Apellidos *
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="apellidos"
                            name="apellidos"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="telefono" class="form-label">
                            Teléfono
                        </label>
                        <input
                            type="tel"
                            class="form-control"
                            id="telefono"
                            name="telefono"
                            maxlength="15"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="correo" class="form-label">
                            Correo electrónico
                        </label>
                        <input
                            type="email"
                            class="form-control"
                            id="correo"
                            name="correo"
                            maxlength="120"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="direccion" class="form-label">
                            Dirección
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="direccion"
                            name="direccion"
                            maxlength="200"
                        >
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php?pagina=clientes"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Registrar cliente
                    </button>
                </div>

            </form>

        </div>
    </div>

    <p class="text-muted mt-3 small">
        * Los campos marcados son obligatorios.
    </p>

</div>

</body>
</html>
