
<?php
$nombreCliente = $clienteActual['nombres'] . ' ' .
                 $clienteActual['apellidos'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Cliente | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success shadow-sm">
    <div class="container">
        <span class="navbar-brand fw-bold">🏟️ PoliGestión</span>

        <a href="index.php?pagina=logout"
           class="btn btn-outline-light btn-sm">
            Cerrar sesión
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h2>¡Bienvenido, <?= htmlspecialchars($nombreCliente) ?>!</h2>
        <p class="text-muted">
            Este es tu espacio personal en PoliGestión.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">📅 Mis reservaciones</h5>
                    <p class="card-text">
                        Consulta tus reservaciones y su estado.
                    </p>
                    <a href="index.php?pagina=mis_reservas"
                       class="btn btn-success">
                        Ver reservaciones
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">➕ Solicitar reservación</h5>
                    <p class="card-text">
                        Solicita el uso de las instalaciones deportivas.
                    </p>
                    <a href="index.php?pagina=solicitar_reserva"
                       class="btn btn-success">
                        Nueva solicitud
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">👤 Mi perfil</h5>
                    <p class="card-text">
                        Consulta tus datos personales y de contacto.
                    </p>
                    <a href="index.php?pagina=mi_perfil"
                       class="btn btn-success">
                        Ver mi perfil
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

<footer class="text-center text-muted py-4">
    <small>PoliGestión - Polideportivo Los Ceibos</small>
</footer>

</body>
</html>
