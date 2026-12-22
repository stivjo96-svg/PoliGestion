<?php
$tituloPagina='Eventos deportivos';
$paginaActivaMenu='eventos';
$opcionesMenu=[['dashboard','house-door-fill','Panel principal'],['usuarios','people-fill','Usuarios'],['clientes','person-vcard-fill','Clientes'],['instalaciones','building','Instalaciones'],['reservas','calendar-check-fill','Reservaciones'],['pagos','cash-stack','Pagos'],['finanzas','graph-up-arrow','Finanzas'],['eventos','trophy-fill','Eventos deportivos']];
$rutaCerrarSesion='index.php?pagina=logout';
$e=static function($v){return htmlspecialchars((string)($v ?? ''),ENT_QUOTES,'UTF-8');};
$eventos=$eventos ?? [];
$eventoEditar=$eventoEditar ?? null;
$edicion=$eventoEditar !== null;
$estados=['Programado'=>'estado-finalizada','En curso'=>'estado-activo','Finalizado'=>'estado-pagado','Cancelado'=>'estado-cancelada'];
$contadores=array_fill_keys(array_keys($estados),0);
foreach($eventos as $evento){if(isset($contadores[$evento['estado']]))$contadores[$evento['estado']]++;}
$indicadores=[['Total de eventos',count($eventos),'total','trophy-fill'],['Programados',$contadores['Programado'],'total','calendar-event'],['En curso',$contadores['En curso'],'activo','play-circle-fill'],['Finalizados',$contadores['Finalizado'],'activo','check-circle-fill'],['Cancelados',$contadores['Cancelado'],'bloqueado','x-circle-fill']];
$mensaje=$_SESSION['mensaje_eventos'] ?? '';
$tipoMensaje=($_SESSION['tipo_eventos'] ?? '')==='success'?'success':'danger';
unset($_SESSION['mensaje_eventos'],$_SESSION['tipo_eventos']);
$token=$_SESSION['csrf_eventos'] ?? '';
$fechaInput=static function($v){return $v ? str_replace(' ','T',substr($v,0,16)) : '';};
$fechaVista=static function($v){$f=DateTimeImmutable::createFromFormat('Y-m-d H:i:s',(string)$v);return $f?$f->format('d/m/Y H:i'):$v;};
require __DIR__.'/../layouts/header.php';
require __DIR__.'/../layouts/sidebar.php';
?>
<main class="main-content usuarios-page">
    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div><h1 class="page-title"><i class="bi bi-trophy-fill me-2" aria-hidden="true"></i>Eventos deportivos</h1><p class="page-subtitle mb-0">Programación de actividades del Polideportivo Los Ceibos</p></div>
        <a href="index.php?pagina=eventos#formEvento" class="btn btn-success btn-nuevo"><i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Nuevo evento</a>
    </section>
    <?php if($mensaje !== ''): ?><div class="alert alert-<?= $e($tipoMensaje) ?> alert-dismissible fade show" role="alert"><?= $e($mensaje) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div><?php endif; ?>
    <section class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-5 g-3 mb-4" aria-label="Indicadores de eventos">
    <?php foreach($indicadores as $i): ?><div class="col"><div class="usuario-indicador indicador-<?= $e($i[2]) ?>"><div class="indicador-icono"><i class="bi bi-<?= $e($i[3]) ?>" aria-hidden="true"></i></div><div><span><?= $e($i[0]) ?></span><h3><?= $e($i[1]) ?></h3></div></div></div><?php endforeach; ?>
    </section>
    <section id="formEvento" class="card formulario-usuario mb-4" style="scroll-margin-top:90px">
        <div class="formulario-usuario-encabezado d-flex align-items-center gap-3"><div class="formulario-usuario-icono"><i class="bi bi-calendar-plus" aria-hidden="true"></i></div><div><h2 class="h5 mb-1"><?= $edicion?'Editar evento #'.(int)$eventoEditar['id_evento']:'Registrar nuevo evento' ?></h2><p class="small text-muted mb-0">Los campos marcados con * son obligatorios.</p></div></div>
        <form id="registroEvento" method="POST" action="index.php?pagina=<?= $edicion?'actualizar_evento':'guardar_evento' ?>">
            <input type="hidden" name="csrf_eventos" value="<?= $e($token) ?>">
            <?php if($edicion): ?><input type="hidden" name="id_evento" value="<?= (int)$eventoEditar['id_evento'] ?>"><?php endif; ?>
            <div class="formulario-usuario-cuerpo card-body"><div class="row g-3">
                <div class="col-12"><label for="tituloEvento" class="form-label">Título *</label><div class="input-group"><span class="input-group-text"><i class="bi bi-trophy" aria-hidden="true"></i></span><input class="form-control" name="titulo" id="tituloEvento" maxlength="150" required value="<?= $e($eventoEditar['titulo'] ?? '') ?>" placeholder="Ej. Campeonato de fútbol"></div></div>
                <div class="col-md-6"><label for="inicioEvento" class="form-label">Fecha y hora de inicio *</label><input type="datetime-local" class="form-control" id="inicioEvento" name="fecha_inicio" required value="<?= $e($fechaInput($eventoEditar['fecha_inicio'] ?? '')) ?>"></div>
                <div class="col-md-6"><label for="finEvento" class="form-label">Fecha y hora de finalización *</label><input type="datetime-local" class="form-control" id="finEvento" name="fecha_fin" required value="<?= $e($fechaInput($eventoEditar['fecha_fin'] ?? '')) ?>"></div>
                <div class="col-md-6"><label for="lugarEvento" class="form-label">Lugar</label><div class="input-group"><span class="input-group-text"><i class="bi bi-geo-alt" aria-hidden="true"></i></span><input class="form-control" id="lugarEvento" name="lugar" maxlength="120" value="<?= $e($eventoEditar['lugar'] ?? '') ?>" placeholder="Instalación o espacio deportivo"></div></div>
                <div class="col-md-6"><label for="responsableEvento" class="form-label">Responsable</label><div class="input-group"><span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span><input class="form-control" id="responsableEvento" name="responsable" maxlength="120" value="<?= $e($eventoEditar['responsable'] ?? '') ?>" placeholder="Nombre de la persona responsable"></div></div>
                <div class="col-12"><label for="descripcionEvento" class="form-label">Descripción</label><textarea class="form-control" id="descripcionEvento" name="descripcion" rows="3" maxlength="4000" placeholder="Detalles de la actividad"><?= $e($eventoEditar['descripcion'] ?? '') ?></textarea></div>
            </div><div class="formulario-usuario-nota mt-3"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Los eventos se crean como Programado. Registrar un evento no bloquea automáticamente los horarios de reservaciones.</span></div></div>
            <div class="formulario-usuario-acciones"><?php if($edicion): ?><a href="index.php?pagina=eventos" class="btn btn-outline-secondary">Cancelar edición</a><?php else: ?><button type="reset" class="btn btn-outline-secondary">Limpiar</button><?php endif; ?><button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-2" aria-hidden="true"></i><?= $edicion?'Guardar cambios':'Registrar evento' ?></button></div>
        </form>
    </section>
    <section class="card modulo-filtros mb-4"><div class="card-body"><div class="row g-3 align-items-end">
        <div class="col-lg-4"><label for="buscarEvento" class="form-label">Buscar evento</label><div class="input-group"><span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span><input class="form-control" id="buscarEvento" placeholder="Título, lugar, responsable o ID"></div></div>
        <div class="col-sm-6 col-lg-3"><label for="estadoEvento" class="form-label">Estado</label><select class="form-select" id="estadoEvento"><option value="">Todos los estados</option><?php foreach(array_keys($estados) as $estado): ?><option><?= $e($estado) ?></option><?php endforeach; ?></select></div>
        <div class="col-sm-6 col-lg-3"><label for="fechaEvento" class="form-label">Fecha del evento</label><input type="date" class="form-control" id="fechaEvento"></div>
        <div class="col-lg-2 d-grid"><button type="button" id="limpiarEventos" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i>Limpiar</button></div>
    </div></div></section>
    <section class="card modulo-tabla"><div class="modulo-tabla-encabezado"><h5 class="mb-0">Eventos registrados</h5><span class="contador-registros" id="contadorEventos" aria-live="polite"><?= count($eventos) ?> registros</span></div>
    <div class="table-responsive"><table class="table table-hover tabla-usuarios align-middle"><thead><tr><th>ID / evento</th><th>Inicio</th><th>Finalización</th><th>Lugar</th><th>Responsable</th><th>Registrado por</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
    <?php foreach($eventos as $evento): $estado=$evento['estado']; $acciones=$estado==='Programado'?['En curso'=>'Iniciar','Cancelado'=>'Cancelar']:($estado==='En curso'?['Finalizado'=>'Finalizar','Cancelado'=>'Cancelar']:[]); ?>
        <tr class="fila-evento" data-estado="<?= $e($estado) ?>" data-inicio="<?= $e(substr($evento['fecha_inicio'],0,10)) ?>" data-fin="<?= $e(substr($evento['fecha_fin'],0,10)) ?>">
            <td><small class="text-muted">#<?= (int)$evento['id_evento'] ?></small><strong class="d-block"><?= $e($evento['titulo']) ?></strong><?php if(!empty($evento['descripcion'])): ?><small class="d-block text-muted text-break" style="max-width:340px;white-space:pre-wrap"><?= $e($evento['descripcion']) ?></small><?php endif; ?></td>
            <td class="text-nowrap"><?= $e($fechaVista($evento['fecha_inicio'])) ?></td><td class="text-nowrap"><?= $e($fechaVista($evento['fecha_fin'])) ?></td><td><?= $e($evento['lugar'] ?? '—') ?></td><td><?= $e($evento['responsable'] ?? '—') ?></td><td><?= $e($evento['nombre_creador'] ?? '—') ?></td>
            <td><span class="estado <?= $e($estados[$estado] ?? 'estado-desconocido') ?>"><?= $e($estado) ?></span></td>
            <td><div class="d-flex gap-2 flex-wrap align-items-center">
            <?php if($estado==='Programado'): ?><a class="btn btn-editar" title="Editar evento" aria-label="Editar evento" href="index.php?pagina=eventos&amp;editar=<?= (int)$evento['id_evento'] ?>#formEvento"><i class="bi bi-pencil-square" aria-hidden="true"></i></a><?php endif; ?>
            <?php foreach($acciones as $nuevo=>$accion): ?><form class="accion-evento" method="POST" action="index.php?pagina=cambiar_estado_evento" data-accion="<?= $e($accion) ?>"><input type="hidden" name="csrf_eventos" value="<?= $e($token) ?>"><input type="hidden" name="id_evento" value="<?= (int)$evento['id_evento'] ?>"><input type="hidden" name="nuevo_estado" value="<?= $e($nuevo) ?>"><button type="submit" class="btn btn-sm <?= $nuevo==='Cancelado'?'btn-outline-danger':'btn-success' ?>"><?= $e($accion) ?></button></form><?php endforeach; ?>
            <?php if(!$acciones): ?><span class="text-muted small">Procesado</span><?php endif; ?></div></td>
        </tr>
    <?php endforeach; ?>
    <tr id="sinEventos" <?= $eventos?'hidden':'' ?>><td colspan="8" class="tabla-sin-resultados"><i class="bi bi-calendar-x" aria-hidden="true"></i>No se encontraron eventos.</td></tr>
    </tbody></table></div></section>
</main>
<script>
(()=>{
 const buscar=document.getElementById('buscarEvento'),estado=document.getElementById('estadoEvento'),fecha=document.getElementById('fechaEvento'),filas=[...document.querySelectorAll('.fila-evento')];
 const normalizar=v=>v.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();
 function filtrar(){let cantidad=0;for(const fila of filas){const visible=normalizar(fila.textContent).includes(normalizar(buscar.value))&&(!estado.value||fila.dataset.estado===estado.value)&&(!fecha.value||(fila.dataset.inicio<=fecha.value&&fila.dataset.fin>=fecha.value));fila.hidden=!visible;if(visible)cantidad++;}document.getElementById('contadorEventos').textContent=cantidad+' de '+filas.length+' registros';document.getElementById('sinEventos').hidden=cantidad!==0;}
 buscar.addEventListener('input',filtrar);estado.addEventListener('change',filtrar);fecha.addEventListener('change',filtrar);document.getElementById('limpiarEventos').addEventListener('click',()=>{buscar.value=estado.value=fecha.value='';filtrar();});filtrar();
 const inicio=document.getElementById('inicioEvento'),fin=document.getElementById('finEvento');
 function validar(){fin.setCustomValidity(inicio.value&&fin.value&&fin.value<=inicio.value?'La finalización debe ser posterior al inicio.':'');}
 inicio.addEventListener('input',validar);fin.addEventListener('input',validar);document.getElementById('registroEvento').addEventListener('reset',()=>{setTimeout(validar,0);});validar();
 document.querySelectorAll('.accion-evento').forEach(f=>f.addEventListener('submit',e=>{if(!confirm('¿'+f.dataset.accion+' este evento?'))e.preventDefault();}));
})();
</script>
<?php require __DIR__.'/../layouts/footer.php'; ?>
