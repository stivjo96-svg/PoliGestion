<?php
$tituloPagina = 'Mi panel';
$esc = static fn($v) => htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$nombreCliente = trim(($clienteActual['nombres'] ?? '').' '.($clienteActual['apellidos'] ?? ''));
$reservas = $reservas ?? [];
$conteos = array_count_values(array_column($reservas,'estado'));
$indicadores = [ ['Mis reservaciones',count($reservas),'calendar3','total'], ['Pendientes',$conteos['Pendiente'] ?? 0,'clock-fill','inactivo'], ['Confirmadas',$conteos['Confirmada'] ?? 0,'calendar-check-fill','activo'], ['Finalizadas',$conteos['Finalizada'] ?? 0,'check-circle-fill','total'] ];
$accesos = [ ['disponibilidad_cliente','building','Instalaciones y horarios','Consulta espacios, tarifas y horarios ocupados.'],['solicitar_reserva','calendar-plus','Solicitar reservación','Envía una nueva solicitud para aprobación.'],['mis_reservas','calendar-check-fill','Mis reservaciones','Consulta y gestiona tus solicitudes.'],['mi_perfil','person-vcard-fill','Mi perfil','Consulta tus datos personales.'] ];
require __DIR__.'/../layouts/header.php'; require __DIR__.'/../layouts/sidebar.php';
?>
<main class="main-content dashboard-page usuarios-page">
    <section class="dashboard-bienvenida"><h1>¡Bienvenido, <?= $esc($nombreCliente) ?>!</h1><p>Tu espacio personal en PoliGestión · Polideportivo Los Ceibos</p></section>
    <section class="row g-3 mb-4"><?php foreach($indicadores as $i): ?><div class="col-12 col-sm-6 col-xl-3"><div class="usuario-indicador indicador-<?= $esc($i[3]) ?>"><div class="indicador-icono"><i class="bi bi-<?= $esc($i[2]) ?>"></i></div><div><span><?= $esc($i[0]) ?></span><h3><?= (int)$i[1] ?></h3></div></div></div><?php endforeach; ?></section>
    <h2 class="h5 mb-3">¿Qué deseas hacer?</h2>
    <section class="row g-3 mb-4"><?php foreach($accesos as $a): ?><div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body d-flex flex-column align-items-start"><div class="indicador-icono mb-3" style="--color-indicador:#073B78;--fondo-indicador:#DBEAFE"><i class="bi bi-<?= $esc($a[1]) ?>"></i></div><h3 class="h5"><?= $esc($a[2]) ?></h3><p class="text-muted flex-grow-1"><?= $esc($a[3]) ?></p><a href="index.php?pagina=<?= $esc($a[0]) ?>" class="btn btn-success">Ingresar <i class="bi bi-arrow-right ms-1"></i></a></div></div></div><?php endforeach; ?></section>
    <section class="banner-deportivo"><div><h2>Juntos impulsamos el deporte</h2><p>Deporte · Organización · Comunidad</p><p class="mt-2">Polideportivo Los Ceibos</p></div><i class="bi bi-trophy-fill"></i></section>
</main>
<?php require __DIR__.'/../layouts/footer.php'; ?>
