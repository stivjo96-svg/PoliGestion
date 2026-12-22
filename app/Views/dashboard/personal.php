<?php
$esVoley = $rolPanel === 3;
$tituloPagina = $esVoley ? 'Panel del Club de Vóley' : 'Panel del cuidador';
$esc = static fn($v) => htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$conteos = array_column($resumen['conteos'] ?? [],'cantidad','estado');
$indicadores = [
 ['Solicitudes pendientes',$errorPanel ? '—' : ($conteos['Pendiente'] ?? 0),'clock-fill','total'],
 ['Reservas confirmadas',$errorPanel ? '—' : ($conteos['Confirmada'] ?? 0),'calendar-check-fill','activo'],
 ['Reservas finalizadas',$errorPanel ? '—' : ($conteos['Finalizada'] ?? 0),'check-circle-fill','total'],
 ['Reservas por cobrar',$porCobrar ?? '—','cash-stack','inactivo']
];
$accesos = $esVoley ? [ ['reservas','calendar-check-fill','Reservaciones de vóley'],['pagos','cash-stack','Cobros e historial de vóley'] ] : [ ['crear_reserva','calendar-plus','Nueva reservación'],['clientes','person-vcard-fill','Clientes'],['reservas','calendar-check-fill','Reservaciones'],['pagos','cash-stack','Cobros autorizados'],['novedades','exclamation-triangle-fill','Novedades'] ];
require __DIR__.'/../layouts/header.php'; require __DIR__.'/../layouts/sidebar.php';
?>
<main class="main-content dashboard-page usuarios-page">
    <section class="dashboard-bienvenida"><h1>¡Bienvenido, <?= $esc($_SESSION['nombre'] ?? '') ?>!</h1><p><?= $esc($tituloPagina) ?> · Polideportivo Los Ceibos</p></section>
    <?php if ($errorPanel): ?><div class="alert alert-warning" role="alert"><?= $esc($errorPanel) ?></div><?php endif; ?>
    <p class="text-muted mb-3"><?= $esVoley ? 'Consulta de reservaciones y cobros de las canchas de vóley 1 y 2.' : 'Gestión operativa de reservaciones y clientes. Los cobros se limitan a la cancha sintética autorizada.' ?></p>
    <section class="row g-3 mb-4">
        <?php foreach ($indicadores as $i): ?><div class="col-12 col-sm-6 col-xl-3"><div class="usuario-indicador indicador-<?= $esc($i[3]) ?>"><div class="indicador-icono"><i class="bi bi-<?= $esc($i[2]) ?>"></i></div><div><span><?= $esc($i[0]) ?></span><h3><?= $esc($i[1]) ?></h3></div></div></div><?php endforeach; ?>
    </section>
    <section class="row g-3 mb-4">
        <div class="col-lg-8"><div class="panel-dashboard"><div class="panel-encabezado"><h4><i class="bi bi-calendar3 me-2"></i>Próximas reservaciones</h4><a href="index.php?pagina=reservas">Ver todas <i class="bi bi-arrow-right"></i></a></div><div class="panel-contenido"><div class="table-responsive"><table class="table table-hover tabla-dashboard"><thead><tr><th>Fecha</th><th>Horario</th><th>Instalación</th><th>Estado</th></tr></thead><tbody>
        <?php foreach ($resumen['proximas'] ?? [] as $r): ?><tr><td><?= $esc($r['fecha_reserva']) ?></td><td class="text-nowrap"><?= $esc(substr($r['hora_inicio'],0,5).' – '.substr($r['hora_fin'],0,5)) ?></td><td><?= $esc($r['instalacion']) ?></td><td><span class="estado <?= $r['estado']==='Confirmada'?'estado-confirmada':'estado-pendiente' ?>"><?= $esc($r['estado']) ?></span></td></tr><?php endforeach; ?>
        <?php if (empty($resumen['proximas'])): ?><tr><td colspan="4" class="text-center text-muted py-4"><?= $errorPanel ? 'Información no disponible.' : 'No existen próximas reservaciones pendientes o confirmadas.' ?></td></tr><?php endif; ?>
        </tbody></table></div></div></div></div>
        <div class="col-lg-4"><div class="panel-dashboard"><div class="panel-encabezado"><h4><i class="bi bi-lightning-charge-fill me-2"></i>Accesos rápidos</h4></div><div class="panel-contenido"><div class="accesos-rapidos"><?php foreach ($accesos as $a): ?><a class="acceso-rapido" href="index.php?pagina=<?= $esc($a[0]) ?>"><i class="bi bi-<?= $esc($a[1]) ?>"></i><span><?= $esc($a[2]) ?></span></a><?php endforeach; ?></div></div></div></div>
    </section>
    <section class="banner-deportivo"><div><h2>Juntos impulsamos el deporte</h2><p>Deporte · Organización · Comunidad</p><p class="mt-2">Polideportivo Los Ceibos</p></div><i class="bi bi-trophy-fill"></i></section>
</main>
<?php require __DIR__.'/../layouts/footer.php'; ?>
