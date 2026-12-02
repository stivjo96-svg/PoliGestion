<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: #1e293b;
            min-height: 100vh;
            color: white;
            padding: 25px 15px;
        }

        .sidebar h3 {
            color: #4ade80;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .welcome-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">
            <h3>PoliGestión</h3>

            <a href="#" class="active">🏠 Panel principal</a>
            <a href="index.php?pagina=usuarios">👥 Usuarios</a>
            <a href="index.php?pagina=logout">🚪 Cerrar sesión</a>
            <a href="index.php?pagina=instalaciones">🏟️ Instalaciones</a>
            <a href="index.php?pagina=reservas">📅 Reservaciones</a>
            <a href="#">💰 Finanzas</a>
            <a href="#">🎉 Eventos</a>
            <a href="#">🔧 Novedades</a>
            <a href="#">📊 Informes</a>
        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Panel de administración</h2>
                    <p class="text-muted">Polideportivo Los Ceibos</p>
                </div>

                <span class="badge bg-success fs-6">Administrador</span>
            </div>

            <div class="welcome-card">
                <h4>¡Bienvenido a PoliGestión!</h4>
                <p class="text-muted mb-0">
                    Desde este panel podrás administrar los recursos,
                    reservaciones, usuarios y actividades del polideportivo.
                </p>
            </div>

        </main>

    </div>
</div>

</body>
</html>