
<?php

$tituloPagina = 'Panel principal';

// MENÚ ADMINISTRATIVO
$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos']
];

// CIERRE DE SESIÓN
$rutaCerrarSesion = 'index.php?pagina=logout';

// DATOS RECIBIDOS DEL CONTROLADOR
$estadisticas = $estadisticas ?? [];
$proximasReservas = $proximasReservas ?? [];
$errorDashboard = $errorDashboard ?? null;

// INDICADORES
$reservasActivas = $estadisticas['reservas_activas'] ?? null;
$totalUsuarios = $estadisticas['total_usuarios'] ?? null;
$ingresosMes = $estadisticas['ingresos_mes'] ?? null;
$totalNovedades = $estadisticas['total_novedades'] ?? null;

// COMPONENTES VISUALES
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';

?>

<main class="main-content dashboard-page">

    <!-- BIENVENIDA -->

    <section class="dashboard-bienvenida">

        <h1>
            ¡Bienvenido a PoliGestión!
        </h1>

        <p>
            Panel de control - Polideportivo Los Ceibos
        </p>

    </section>


    <!-- MENSAJE DE ERROR -->

    <?php if (!empty($errorDashboard)): ?>

        <div class="alert alert-danger">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            <?= htmlspecialchars(
                $errorDashboard,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </div>

    <?php endif; ?>


    <!-- TARJETAS ESTADÍSTICAS -->

    <section class="row g-3 mb-4">

        <!-- RESERVACIONES ACTIVAS -->

        <div class="col-6 col-xl-3">

            <div class="tarjeta-estadistica tarjeta-azul">

                <i class="bi bi-calendar-check-fill icono"></i>

                <h3>Reservas activas</h3>

                <div class="valor">

                    <?= $reservasActivas !== null
                        ? number_format($reservasActivas, 0, ',', '.')
                        : '—' ?>

                </div>

                <small>Reservaciones confirmadas</small>

            </div>

        </div>


        <!-- USUARIOS REGISTRADOS -->

        <div class="col-6 col-xl-3">

            <div class="tarjeta-estadistica tarjeta-verde">

                <i class="bi bi-people-fill icono"></i>

                <h3>Usuarios</h3>

                <div class="valor">

                    <?= $totalUsuarios !== null
                        ? number_format($totalUsuarios, 0, ',', '.')
                        : '—' ?>

                </div>

                <small>Usuarios registrados</small>

            </div>

        </div>


        <!-- INGRESOS DEL MES -->

        <div class="col-6 col-xl-3">

            <div class="tarjeta-estadistica tarjeta-oscura">

                <i class="bi bi-currency-dollar icono"></i>

                <h3>Ingresos del mes</h3>

                <div class="valor">

                    <?= $ingresosMes !== null
                        ? '$ ' . number_format($ingresosMes, 2, ',', '.')
                        : '—' ?>

                </div>

                <small>Ingresos aprobados</small>

            </div>

        </div>


        <!-- NOVEDADES -->

        <div class="col-6 col-xl-3">

            <div class="tarjeta-estadistica tarjeta-clara">

                <i class="bi bi-tools icono"></i>

                <h3>Novedades</h3>

                <div class="valor">

                    <?= $totalNovedades !== null
                        ? number_format($totalNovedades, 0, ',', '.')
                        : '—' ?>

                </div>

                <small>Novedades sin resolver</small>

            </div>

        </div>

    </section>


    <!-- RESERVACIONES Y ACCESOS RÁPIDOS -->

    <section class="row g-3 mb-4">

        <!-- PRÓXIMAS RESERVACIONES -->

        <div class="col-lg-8">

            <div class="panel-dashboard">

                <div class="panel-encabezado">

                    <h4>
                        <i class="bi bi-calendar3 me-2"></i>
                        Próximas reservaciones
                    </h4>

                    <a href="index.php?pagina=reservas">

                        Ver todas
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

                <div class="panel-contenido">

                    <div class="table-responsive">

                        <table class="table table-hover tabla-dashboard">

                            <thead>

                                <tr>
                                    <th>Fecha</th>
                                    <th>Horario</th>
                                    <th>Instalación</th>
                                    <th>Estado</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php if (!empty($proximasReservas)): ?>

                                    <?php foreach ($proximasReservas as $reserva): ?>

                                        <tr>

                                            <!-- FECHA -->

                                            <td>

                                                <?= date(
                                                    'd/m/Y',
                                                    strtotime($reserva['fecha_reserva'])
                                                ) ?>

                                            </td>


                                            <!-- HORARIO -->

                                            <td class="text-nowrap">

                                                <?= htmlspecialchars(
                                                    substr($reserva['hora_inicio'], 0, 5),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                                -

                                                <?= htmlspecialchars(
                                                    substr($reserva['hora_fin'], 0, 5),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </td>


                                            <!-- INSTALACIÓN -->

                                            <td>

                                                <?= htmlspecialchars(
                                                    $reserva['instalacion'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </td>


                                            <!-- ESTADO -->

                                            <td>

                                                <span class="estado estado-confirmada">

                                                    <?= htmlspecialchars(
                                                        $reserva['estado'],
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>

                                                </span>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>

                                        <td colspan="4"
                                            class="sin-registros">

                                            <i class="bi bi-calendar-event fs-3 d-block mb-2"></i>

                                            <?php if (!empty($errorDashboard)): ?>

                                                No se pudieron consultar
                                                las reservaciones.

                                            <?php else: ?>

                                                No existen próximas
                                                reservaciones confirmadas.

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>


        <!-- ACCESOS RÁPIDOS -->

        <div class="col-lg-4">

            <div class="panel-dashboard">

                <div class="panel-encabezado">

                    <h4>

                        <i class="bi bi-lightning-charge-fill me-2"></i>
                        Accesos rápidos

                    </h4>

                </div>

                <div class="panel-contenido">

                    <div class="accesos-rapidos">

                        <a href="index.php?pagina=crear_reserva"
                            class="acceso-rapido">

                            <i class="bi bi-calendar-plus"></i>

                            <span>Nueva reserva</span>

                        </a>


                        <a href="index.php?pagina=usuarios"
                            class="acceso-rapido">

                            <i class="bi bi-people-fill"></i>

                            <span>Usuarios</span>

                        </a>


                        <a href="index.php?pagina=pagos"
                            class="acceso-rapido">

                            <i class="bi bi-wallet2"></i>

                            <span>Pagos</span>

                        </a>


                        <a href="index.php?pagina=clientes"
                            class="acceso-rapido">

                            <i class="bi bi-person-vcard"></i>

                            <span>Clientes</span>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- BANNER INSTITUCIONAL -->

    <section class="banner-deportivo">

        <div>

            <h2>
                Juntos impulsamos el deporte
            </h2>

            <p>
                Deporte · Organización · Comunidad
            </p>

            <p class="mt-2">
                Polideportivo Los Ceibos
            </p>

        </div>

        <i class="bi bi-trophy-fill"></i>

    </section>

</main>

<?php
require __DIR__ . '/../layouts/footer.php';
?>
