<?php
// La navegación se determina por el rol; las rutas comprueban los permisos aparte.
$rolMenu = (int) ($_SESSION['id_rol'] ?? 0);
$menus = [
    1 => [
        ['dashboard','house-door-fill','Panel principal'], ['usuarios','people-fill','Usuarios'],
        ['clientes','person-vcard-fill','Clientes'], ['instalaciones','building','Instalaciones'],
        ['reservas','calendar-check-fill','Reservaciones'], ['pagos','cash-stack','Pagos'],
        ['finanzas','graph-up-arrow','Finanzas'], ['eventos','trophy-fill','Eventos deportivos'],
        ['novedades','exclamation-triangle-fill','Novedades'], ['informes','file-earmark-text-fill','Informes mensuales']
    ],
    2 => [
        ['panel_cuidador','house-door-fill','Panel principal'], ['clientes','person-vcard-fill','Clientes'],
        ['reservas','calendar-check-fill','Reservaciones'], ['pagos','cash-stack','Pagos'],
        ['novedades','exclamation-triangle-fill','Novedades']
    ],
    3 => [
        ['panel_voley','house-door-fill','Panel principal'], ['reservas','calendar-check-fill','Reservaciones de vóley'],
        ['pagos','cash-stack','Pagos de vóley']
    ],
    4 => [
        ['panel_cliente','house-door-fill','Mi panel'], ['disponibilidad_cliente','building','Instalaciones y horarios'],
        ['solicitar_reserva','calendar-plus','Solicitar reservación'], ['mis_reservas','calendar-check-fill','Mis reservaciones'],
        ['mi_perfil','person-vcard-fill','Mi perfil']
    ]
];
$opcionesMenu = $menus[$rolMenu] ?? [];
$rutaInicio = $opcionesMenu[0][0] ?? 'login';
$rutaCerrarSesion = isset($_SESSION['id_usuario']) ? 'index.php?pagina=logout' : '';
$actual = (string) ($_GET['pagina'] ?? $rutaInicio);
$grupo = ['crear_usuario'=>'usuarios','editar_usuario'=>'usuarios','crear_cliente'=>'clientes','editar_cliente'=>'clientes','crear_reserva'=>'reservas','editar_reserva_cliente'=>'mis_reservas'];
$paginaActual = $grupo[$actual] ?? $actual;
?>

<aside class="sidebar" id="sidebar">

    <!-- IDENTIDAD INSTITUCIONAL -->
    <div class="sidebar-logo">

        <a href="index.php?pagina=<?= urlencode($rutaInicio) ?>">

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
