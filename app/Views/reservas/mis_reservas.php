<?php
$tituloPagina = 'Mis reservaciones';
$reservas = $reservas ?? [];
$esc = static fn($v) => htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$mensaje = $_SESSION['mensaje_reserva'] ?? '';
$tipo = $_SESSION['tipo_mensaje_reserva'] ?? 'info';
if (!in_array($tipo,['success','danger','warning','info'],true)) $tipo = 'info';
unset($_SESSION['mensaje_reserva'],$_SESSION['tipo_mensaje_reserva']);
$conteos = array_count_values(array_column($reservas,'estado'));
$indicadores = [['Total',count($reservas),'calendar3','total'],['Pendientes',$conteos['Pendiente'] ?? 0,'clock-fill','inactivo'],['Confirmadas',$conteos['Confirmada'] ?? 0,'calendar-check-fill','activo'],['Finalizadas',$conteos['Finalizada'] ?? 0,'check-circle-fill','total']];
$estados = ['Pendiente'=>'estado-pendiente','Confirmada'=>'estado-confirmada','Rechazada'=>'estado-rechazada','Cancelada'=>'estado-cancelada','Finalizada'=>'estado-finalizada'];
$zona = new DateTimeZone('America/Guayaquil');
$limite = (new DateTimeImmutable('now',$zona))->modify('+2 hours');
require __DIR__.'/../layouts/header.php'; require __DIR__.'/../layouts/sidebar.php';
?>
<main class="main-content usuarios-page reservas-page">
    <section class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4"><div><h1 class="page-title"><i class="bi bi-calendar-check-fill me-2"></i>Mis reservaciones</h1><p class="page-subtitle mb-0">Consulta y administra tus solicitudes de reservación.</p></div><a href="index.php?pagina=solicitar_reserva" class="btn btn-success btn-nuevo"><i class="bi bi-calendar-plus me-2"></i>Nueva solicitud</a></section>
    <?php if ($mensaje !== ''): ?><div class="alert alert-<?= $esc($tipo) ?> alert-dismissible fade show" role="alert"><?= $esc($mensaje) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div><?php endif; ?>
    <section class="row g-3 mb-4"><?php foreach($indicadores as $i): ?><div class="col-12 col-sm-6 col-xl-3"><div class="usuario-indicador indicador-<?= $esc($i[3]) ?>"><div class="indicador-icono"><i class="bi bi-<?= $esc($i[2]) ?>"></i></div><div><span><?= $esc($i[0]) ?></span><h3><?= (int)$i[1] ?></h3></div></div></div><?php endforeach; ?></section>
    <section class="card modulo-filtros mb-4"><div class="card-body"><div class="row g-3 align-items-end"><div class="col-md-6"><label for="buscarMis" class="form-label">Buscar instalación o ID</label><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input type="search" id="buscarMis" class="form-control" placeholder="Instalación o número de reserva..."></div></div><div class="col-md-3"><label for="estadoMis" class="form-label">Estado</label><select id="estadoMis" class="form-select"><option value="">Todos</option><?php foreach($estados as $e=>$c): ?><option value="<?= $esc($e) ?>"><?= $esc($e) ?></option><?php endforeach; ?></select></div><div class="col-md-3"><button type="button" class="btn btn-outline-secondary w-100" id="limpiarMis"><i class="bi bi-arrow-clockwise me-1"></i>Limpiar filtros</button></div></div></div></section>
    <section class="card modulo-tabla"><div class="card-header modulo-tabla-encabezado"><h2 class="h5 mb-0">Historial de solicitudes</h2><span class="contador-registros" id="contadorMis" aria-live="polite"><?= count($reservas) ?> reservaciones</span></div><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle tabla-usuarios"><thead><tr><th>ID</th><th>Instalación</th><th>Fecha</th><th>Horario</th><th>Tarifa base</th><th>Estado</th><th>Solicitud</th><th>Acciones</th></tr></thead><tbody>
    <?php foreach($reservas as $r): $id=(int)$r['id_reserva']; $estado=$r['estado']; $inicio=DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$r['fecha_reserva'].' '.substr($r['hora_inicio'],0,5).':00',$zona); $puede=in_array($estado,['Pendiente','Confirmada'],true) && $inicio && $inicio>$limite; ?>
    <tr class="fila-mis" data-estado="<?= $esc($estado) ?>" data-busqueda="<?= $esc($id.' #'.$id.' '.$r['nombre_instalacion']) ?>"><td>#<?= $id ?></td><td><?= $esc($r['nombre_instalacion']) ?></td><td class="text-nowrap"><?= $esc($r['fecha_reserva']) ?></td><td class="text-nowrap"><?= $esc(substr($r['hora_inicio'],0,5).' – '.substr($r['hora_fin'],0,5)) ?></td><td class="text-nowrap">$<?= number_format((float)$r['valor_tarifa'],2) ?> / <?= $esc($r['unidad_cobro']) ?></td><td><span class="estado <?= $estados[$estado] ?? 'estado-desconocido' ?>"><?= $esc($estado) ?></span></td><td><?= $esc($r['fecha_solicitud'] ?? '') ?></td><td><?php if($puede): ?><div class="d-flex flex-wrap gap-2"><a href="index.php?pagina=editar_reserva_cliente&amp;id_reserva=<?= $id ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil-square me-1"></i>Modificar</a><form method="POST" action="index.php?pagina=cancelar_reserva_cliente" onsubmit="return confirm('¿Deseas cancelar esta reservación?');"><input type="hidden" name="id_reserva" value="<?= $id ?>"><button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg me-1"></i>Cancelar</button></form></div><?php else: ?><span class="text-muted small">No disponible</span><?php endif; ?></td></tr>
    <?php endforeach; ?>
    <tr id="sinMis" <?= $reservas?'hidden':'' ?>><td colspan="8" class="tabla-sin-resultados"><i class="bi bi-calendar-x"></i><span id="mensajeSinMis"><?= $reservas?'No se encontraron reservaciones.':'Todavía no tienes reservaciones registradas.' ?></span></td></tr></tbody></table></div><p class="text-muted small mb-0 mt-3"><i class="bi bi-info-circle me-1"></i>La cancelación o modificación requiere más de dos horas de anticipación. Las modificaciones necesitan una nueva aprobación.</p></div></section>
</main>
<script>
(function(){
 const buscar=document.getElementById('buscarMis'), estado=document.getElementById('estadoMis'), filas=[...document.querySelectorAll('.fila-mis')];
 const normalizar=s=>s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').trim();
 function filtrar(){let n=0;filas.forEach(f=>{f.hidden=!(normalizar(f.dataset.busqueda).includes(normalizar(buscar.value))&&(!estado.value||f.dataset.estado===estado.value));if(!f.hidden)n++;});document.getElementById('sinMis').hidden=n!==0;document.getElementById('contadorMis').textContent=n+' de '+filas.length+' reservaciones';}
 buscar.addEventListener('input',filtrar);estado.addEventListener('change',filtrar);document.getElementById('limpiarMis').addEventListener('click',()=>{buscar.value='';estado.value='';filtrar();buscar.focus();});filtrar();
})();
</script>
<?php require __DIR__.'/../layouts/footer.php'; ?>
