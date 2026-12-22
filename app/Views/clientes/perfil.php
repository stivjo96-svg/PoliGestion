<?php
$tituloPagina = 'Mi perfil';
$esc = static fn($v) => htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$campos = ['cedula'=>'Cédula','nombres'=>'Nombres','apellidos'=>'Apellidos','telefono'=>'Teléfono','correo'=>'Correo electrónico','direccion'=>'Dirección'];
require __DIR__.'/../layouts/header.php'; require __DIR__.'/../layouts/sidebar.php';
?>
<main class="main-content usuarios-page">
    <section class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4"><div><h1 class="page-title"><i class="bi bi-person-vcard-fill me-2"></i>Mi perfil</h1><p class="page-subtitle mb-0">Consulta tus datos registrados.</p></div><a href="index.php?pagina=panel_cliente" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Volver al panel</a></section>
    <section class="card formulario-usuario"><div class="card-header formulario-usuario-encabezado"><div class="formulario-usuario-icono"><i class="bi bi-person-fill"></i></div><div><h2 class="h5 mb-1">Información personal</h2><p class="text-muted small mb-0">Consulta de solo lectura.</p></div></div><div class="card-body formulario-usuario-cuerpo"><div class="row g-4"><?php foreach($campos as $k=>$nombre): ?><div class="col-md-6"><div class="form-label"><?= $esc($nombre) ?></div><div class="p-3 border rounded bg-light"><?= $esc(trim((string)($clienteActual[$k] ?? '')) !== '' ? $clienteActual[$k] : 'No registrado') ?></div></div><?php endforeach; ?></div><p class="formulario-usuario-nota mt-4 mb-0"><i class="bi bi-info-circle"></i>Solicita al administrador o al cuidador la actualización de tus datos.</p></div></section>
</main>
<?php require __DIR__.'/../layouts/footer.php'; ?>
