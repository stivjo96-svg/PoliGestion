
<?php

$paginaActual = $_GET['pagina'] ?? 'dashboard';

$opcionesMenu = $opcionesMenu ?? [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios']
];

    // Incorporar el módulo financiero al menú del administrador
        if (
            (int) ($_SESSION['id_rol'] ?? 0) === 1 &&
            !in_array('finanzas', array_column($opcionesMenu, 0), true)
        ) {
            $opcionesMenu[] = [
                'finanzas',
                'graph-up-arrow',
                'Finanzas'
            ];
        }
?>

<aside class="sidebar" id="sidebar">

    <!-- IDENTIDAD INSTITUCIONAL -->
    <div class="sidebar-logo">

        <a href="index.php?pagina=dashboard">

            <img src="assets/img/logo-blanco.png"
                alt="PoliGestión - Polideportivo Los Ceibos"
                class="logo-institucional">

        </a>

    </div>

    <!-- MENÚ PRINCIPAL -->
    <nav class="sidebar-menu"
        aria-label="Menú principal">

        <?php foreach ($opcionesMenu as $opcion): ?>

            <?php
                $ruta = $opcion[0];
                $icono = $opcion[1];
                $nombre = $opcion[2];

                $activo = $paginaActual === $ruta;
            ?>

            <a href="index.php?pagina=<?= urlencode($ruta) ?>"
                class="<?= $activo ? 'active' : '' ?>"
                <?= $activo ? 'aria-current="page"' : '' ?>>

                <i class="bi bi-<?= htmlspecialchars($icono, ENT_QUOTES, 'UTF-8') ?>"></i>

                <span>
                    <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>
                </span>

            </a>

        <?php endforeach; ?>

    </nav>

    <!-- CIERRE DE SESIÓN -->
    <?php if (!empty($rutaCerrarSesion)): ?>

        <div class="sidebar-footer">

            <a href="<?= htmlspecialchars($rutaCerrarSesion, ENT_QUOTES, 'UTF-8') ?>">

                <i class="bi bi-box-arrow-right"></i>

                <span>Cerrar sesión</span>

            </a>

        </div>

    <?php endif; ?>

</aside>
