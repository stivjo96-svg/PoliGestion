
<?php

$tituloPagina = $tituloPagina ?? 'PoliGestión';
$nombreUsuario = $_SESSION['nombre'] ?? 'Usuario';
$rolUsuario = $_SESSION['rol'] ?? 'Administrador';

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8') ?>
        | PoliGestión
    </title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
            rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
            rel="stylesheet">

    <!-- ESTILOS GENERALES -->
    <link rel="stylesheet" href="assets/css/estilos.css?v=5">

    <!-- ESTILOS DEL DASHBOARD -->
    <link rel="stylesheet" href="assets/css/dashboard.css">

</head>

<body>

    <!-- ENCABEZADO SUPERIOR -->
    <header class="topbar">

        <button type="button"
                class="menu-toggle d-lg-none"
                id="menuToggle"
                aria-label="Abrir menú"
                aria-controls="sidebar"
                aria-expanded="false">

            <i class="bi bi-list"></i>

        </button>

        <div class="fw-semibold d-none d-lg-block">
            Sistema de Administración Deportiva
        </div>

        <div class="usuario-info">

            <div class="usuario-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>

                <div class="fw-semibold">
                    <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?>
                </div>

                <small class="text-white-50">
                    <?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?>
                </small>

            </div>

        </div>

    </header>
