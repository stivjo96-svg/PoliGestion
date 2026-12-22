<?php
$tituloPagina='Registro de novedades';
$paginaActivaMenu='novedades';
$esAdmin=(int)($_SESSION['id_rol']??0)===1;
$opcionesMenu=$esAdmin?[
 ['dashboard','house-door-fill','Panel principal'],['usuarios','people-fill','Usuarios'],['clientes','person-vcard-fill','Clientes'],['instalaciones','building','Instalaciones'],['reservas','calendar-check-fill','Reservaciones'],['pagos','cash-stack','Pagos'],['finanzas','graph-up-arrow','Finanzas'],['eventos','trophy-fill','Eventos deportivos']
]:[['clientes','person-vcard-fill','Clientes'],['pagos','cash-stack','Pagos']];
$opcionesMenu[]=['novedades','exclamation-triangle-fill','Novedades'];
$rutaCerrarSesion='index.php?pagina=logout';
$e=static function($v){return htmlspecialchars((string)($v??''),ENT_QUOTES,'UTF-8');};
$novedades=$novedades??[];$instalaciones=$instalaciones??[];$fotosNovedades=$fotosNovedades??[];
$estados=['Registrada'=>'estado-finalizada','En seguimiento'=>'estado-pendiente','Resuelta'=>'estado-activo'];
$contadores=array_fill_keys(array_keys($estados),0);
foreach($novedades as $n){if(isset($contadores[$n['estado']]))$contadores[$n['estado']]++;}
$indicadores=[['Total de novedades',count($novedades),'total','clipboard-data'],['Registradas',$contadores['Registrada'],'total','exclamation-circle'],['En seguimiento',$contadores['En seguimiento'],'inactivo','tools'],['Resueltas',$contadores['Resuelta'],'activo','check-circle-fill']];
$mensaje=$_SESSION['mensaje_novedades']??'';$tipoMensaje=($_SESSION['tipo_novedades']??'')==='success'?'success':'danger';
unset($_SESSION['mensaje_novedades'],$_SESSION['tipo_novedades']);
$token=$_SESSION['csrf_novedades']??'';
require __DIR__.'/../layouts/header.php';require __DIR__.'/../layouts/sidebar.php';
?>
<main class="main-content usuarios-page">
 <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
  <div><h1 class="page-title"><i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>Registro de novedades</h1><p class="page-subtitle mb-0">Seguimiento de infraestructura del Polideportivo Los Ceibos</p></div>
  <a href="#formNovedad" class="btn btn-success btn-nuevo"><i class="bi bi-plus-circle me-2"></i>Nueva novedad</a>
 </section>
 <?php if($mensaje!==''): ?><div class="alert alert-<?= $e($tipoMensaje) ?> alert-dismissible fade show" role="alert"><?= $e($mensaje) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div><?php endif; ?>
 <section class="row row-cols-1 row-cols-sm-2 row-cols-xxl-4 g-3 mb-4">
 <?php foreach($indicadores as $i): ?><div class="col"><div class="usuario-indicador indicador-<?= $e($i[2]) ?>"><div class="indicador-icono"><i class="bi bi-<?= $e($i[3]) ?>"></i></div><div><span><?= $e($i[0]) ?></span><h3><?= $e($i[1]) ?></h3></div></div></div><?php endforeach; ?>
 </section>
 <section id="formNovedad" class="card formulario-usuario mb-4" style="scroll-margin-top:90px">
  <div class="formulario-usuario-encabezado d-flex align-items-center gap-3"><div class="formulario-usuario-icono"><i class="bi bi-clipboard-plus"></i></div><div><h2 class="h5 mb-1">Registrar nueva novedad</h2><p class="small text-muted mb-0">Los campos marcados con * son obligatorios.</p></div></div>
  <form method="POST" action="index.php?pagina=guardar_novedad" enctype="multipart/form-data" id="registroNovedad">
   <input type="hidden" name="csrf_novedades" value="<?= $e($token) ?>">
   <div class="formulario-usuario-cuerpo card-body"><div class="row g-3">
    <div class="col-md-6"><label for="instalacionNovedad" class="form-label">Instalación *</label><div class="input-group"><span class="input-group-text"><i class="bi bi-building"></i></span><select id="instalacionNovedad" name="id_instalacion" class="form-select" required><option value="">Seleccione una instalación</option><?php foreach($instalaciones as $i): ?><option value="<?= (int)$i['id_instalacion'] ?>"><?= $e($i['nombre']) ?></option><?php endforeach; ?></select></div></div>
    <div class="col-md-6"><label for="tituloNovedad" class="form-label">Título *</label><input class="form-control" id="tituloNovedad" name="titulo" maxlength="150" required placeholder="Ej. Red deteriorada"></div>
    <div class="col-12"><label for="descripcionNovedad" class="form-label">Descripción *</label><textarea class="form-control" id="descripcionNovedad" name="descripcion" rows="3" maxlength="4000" required placeholder="Describe el problema observado"></textarea></div>
    <div class="col-md-6"><label for="observacionesNovedad" class="form-label">Observaciones</label><textarea class="form-control" id="observacionesNovedad" name="observaciones" rows="3" maxlength="3000"></textarea></div>
    <div class="col-md-6"><label for="fotosNovedad" class="form-label">Fotografías (opcional)</label><input type="file" name="fotos[]" id="fotosNovedad" class="form-control" multiple accept="image/jpeg,image/png,image/webp"><div class="form-text">Hasta 3 imágenes JPG, PNG o WEBP; máximo 3 MB cada una.</div><div id="listaFotosNovedad" class="small text-muted mt-2" aria-live="polite"></div></div>
   </div><div class="formulario-usuario-nota mt-3"><i class="bi bi-info-circle"></i><span>La fecha y el responsable se guardan automáticamente. La novedad no modifica la disponibilidad de la instalación.</span></div></div>
   <div class="formulario-usuario-acciones"><button type="reset" class="btn btn-outline-secondary">Limpiar</button><button type="submit" class="btn btn-success" <?= !$instalaciones?'disabled':'' ?>><i class="bi bi-check-circle me-2"></i>Registrar novedad</button></div>
  </form>
 </section>
 <section class="card modulo-filtros mb-4"><div class="card-body"><div class="row g-3 align-items-end">
  <div class="col-lg-4"><label for="buscarNovedad" class="form-label">Buscar novedad</label><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input id="buscarNovedad" class="form-control" placeholder="Título, descripción, responsable o ID"></div></div>
  <div class="col-sm-6 col-lg-3"><label for="filtroInstalacion" class="form-label">Instalación</label><select id="filtroInstalacion" class="form-select"><option value="">Todas las instalaciones</option><?php foreach($instalaciones as $i): ?><option value="<?= (int)$i['id_instalacion'] ?>"><?= $e($i['nombre']) ?></option><?php endforeach; ?></select></div>
  <div class="col-sm-6 col-lg-2"><label for="filtroEstado" class="form-label">Estado</label><select id="filtroEstado" class="form-select"><option value="">Todos los estados</option><?php foreach(array_keys($estados) as $estado): ?><option><?= $e($estado) ?></option><?php endforeach; ?></select></div>
  <div class="col-sm-6 col-lg-2"><label for="filtroFecha" class="form-label">Fecha</label><input type="date" id="filtroFecha" class="form-control"></div>
  <div class="col-sm-6 col-lg-1 d-grid"><button type="button" class="btn btn-outline-secondary" id="limpiarNovedades" title="Limpiar filtros" aria-label="Limpiar filtros"><i class="bi bi-arrow-clockwise"></i></button></div>
 </div></div></section>
 <section class="card modulo-tabla"><div class="modulo-tabla-encabezado"><h5 class="mb-0">Novedades registradas</h5><span class="contador-registros" id="contadorNovedades" aria-live="polite"><?= count($novedades) ?> registros</span></div>
 <div class="table-responsive"><table class="table table-hover tabla-usuarios align-middle"><thead><tr><th>ID / novedad</th><th>Instalación</th><th>Fecha / responsable</th><th>Fotografías</th><th>Estado</th><th>Observaciones / acciones</th></tr></thead><tbody>
 <?php foreach($novedades as $n): $id=(int)$n['id_novedad'];$estado=$n['estado']; ?>
 <tr class="fila-novedad" data-instalacion="<?= (int)$n['id_instalacion'] ?>" data-estado="<?= $e($estado) ?>" data-fecha="<?= $e(substr((string)$n['fecha_novedad'],0,10)) ?>">
  <td><small class="text-muted">#<?= $id ?></small><strong class="d-block"><?= $e($n['titulo']) ?></strong><small class="d-block text-break" style="max-width:320px;white-space:pre-wrap"><?= $e($n['descripcion']) ?></small></td>
  <td><?= $e($n['nombre_instalacion']) ?></td><td><span class="text-nowrap"><?= $e($n['fecha_novedad']) ?></span><small class="d-block text-muted"><?= $e($n['nombre_registrador']) ?></small></td>
  <td><div class="d-flex gap-2 flex-wrap" style="min-width:100px"><?php foreach($fotosNovedades[$id]??[] as $foto): $url='index.php?pagina=foto_novedad&id='.(int)$foto['id_documento']; ?><a href="<?= $e($url) ?>" target="_blank" rel="noopener" title="<?= $e($foto['nombre_archivo']) ?>"><img src="<?= $e($url) ?>" alt="<?= $e($foto['nombre_archivo']) ?>" loading="lazy" width="64" height="48" class="rounded border" style="object-fit:cover"></a><?php endforeach; ?><?php if(empty($fotosNovedades[$id])): ?><span class="text-muted small">Sin fotos</span><?php endif; ?></div></td>
  <td><span class="estado <?= $e($estados[$estado]??'estado-desconocido') ?>"><?= $e($estado) ?></span></td>
  <td style="min-width:230px"><div class="small text-break mb-2" style="white-space:pre-wrap;max-width:350px"><?= $e($n['observaciones']?:'Sin observaciones') ?></div>
  <?php if($esAdmin&&in_array($estado,['Registrada','En seguimiento'],true)): ?><details><summary class="text-primary small fw-semibold">Registrar seguimiento</summary><form class="mt-2 seguimiento-form" method="POST" action="index.php?pagina=seguimiento_novedad"><input type="hidden" name="csrf_novedades" value="<?= $e($token) ?>"><input type="hidden" name="id_novedad" value="<?= $id ?>"><label for="estado<?= $id ?>" class="form-label small">Nuevo estado</label><select class="form-select form-select-sm mb-2" name="nuevo_estado" id="estado<?= $id ?>" required><option>En seguimiento</option><option>Resuelta</option></select><label for="nota<?= $id ?>" class="form-label small">Observación *</label><textarea class="form-control mb-2" id="nota<?= $id ?>" name="nota_seguimiento" rows="2" maxlength="1500" required></textarea><button class="btn btn-success btn-sm" type="submit">Guardar seguimiento</button></form></details><?php endif; ?>
  </td></tr>
 <?php endforeach; ?>
 <tr id="sinNovedades" <?= $novedades?'hidden':'' ?>><td colspan="6" class="tabla-sin-resultados"><i class="bi bi-clipboard-check"></i>No se encontraron novedades.</td></tr>
 </tbody></table></div></section>
</main>
<script>
(()=>{
const buscar=document.getElementById('buscarNovedad'),inst=document.getElementById('filtroInstalacion'),estado=document.getElementById('filtroEstado'),fecha=document.getElementById('filtroFecha'),filas=[...document.querySelectorAll('.fila-novedad')];
const normalizar=v=>v.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();
function filtrar(){let count=0;for(const f of filas){const visible=normalizar(f.textContent).includes(normalizar(buscar.value))&&(!inst.value||f.dataset.instalacion===inst.value)&&(!estado.value||f.dataset.estado===estado.value)&&(!fecha.value||f.dataset.fecha===fecha.value);f.hidden=!visible;if(visible)count++;}document.getElementById('contadorNovedades').textContent=count+' de '+filas.length+' registros';document.getElementById('sinNovedades').hidden=count!==0;}
buscar.addEventListener('input',filtrar);[inst,estado,fecha].forEach(x=>x.addEventListener('change',filtrar));document.getElementById('limpiarNovedades').addEventListener('click',()=>{buscar.value=inst.value=estado.value=fecha.value='';filtrar();});filtrar();
const fotos=document.getElementById('fotosNovedad'),lista=document.getElementById('listaFotosNovedad');
fotos.addEventListener('change',()=>{const archivos=[...fotos.files];let error='';if(archivos.length>3)error='Selecciona máximo tres fotos.';else if(archivos.some(f=>f.size>3*1024*1024))error='Cada foto debe pesar máximo 3 MB.';fotos.setCustomValidity(error);lista.textContent=error||archivos.map(f=>f.name).join(' · ');});
document.getElementById('registroNovedad').addEventListener('reset',()=>{fotos.setCustomValidity('');lista.textContent='';});
document.querySelectorAll('.seguimiento-form').forEach(form=>form.addEventListener('submit',e=>{if(!confirm('¿Guardar el seguimiento de esta novedad?'))e.preventDefault();}));
})();
</script>
<?php require __DIR__.'/../layouts/footer.php'; ?>
