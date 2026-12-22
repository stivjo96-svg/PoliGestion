<?php
if (empty($_SESSION['id_usuario'])) { header('Location: index.php?pagina=login'); exit; }
if ((int)($_SESSION['id_rol'] ?? 0) !== 1) { http_response_code(403); exit('Acceso denegado.'); }
require_once __DIR__ . '/../app/Controllers/EventoController.php';
if (empty($_SESSION['csrf_eventos'])) $_SESSION['csrf_eventos']=bin2hex(random_bytes(32));
if ($pagina === 'eventos') {
    $controlador = new EventoController();
    $eventos=$controlador->listar();
    $eventoEditar=null;
    if (isset($_GET['editar'])) {
        $id=filter_var($_GET['editar'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        $eventoEditar=$id ? $controlador->buscar($id) : null;
        if (!$eventoEditar || $eventoEditar['estado'] !== 'Programado') {
            $_SESSION['mensaje_eventos']='Solo se pueden editar eventos programados.';
            $_SESSION['tipo_eventos']='danger';
            header('Location: index.php?pagina=eventos'); exit;
        }
    }
    require __DIR__ . '/../app/Views/eventos/index.php';
    return;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido.'); }
$token=$_POST['csrf_eventos'] ?? '';
if (!is_string($token) || !hash_equals($_SESSION['csrf_eventos'],$token)) { http_response_code(403); exit('Solicitud no válida. Regresa a Eventos.'); }
$destino='index.php?pagina=eventos';
try {
    $controlador=new EventoController();
    switch ($pagina) {
        case 'guardar_evento': $controlador->guardar($_POST,(int)$_SESSION['id_usuario']); $mensaje='Evento registrado correctamente.'; break;
        case 'actualizar_evento': $controlador->actualizar($_POST); $mensaje='Evento actualizado correctamente.'; break;
        case 'cambiar_estado_evento': $controlador->cambiarEstado($_POST); $mensaje='Estado actualizado correctamente.'; break;
        default: http_response_code(404); exit('Ruta no encontrada.');
    }
    unset($_SESSION['csrf_eventos']);
    $_SESSION['mensaje_eventos']=$mensaje; $_SESSION['tipo_eventos']='success';
} catch (DomainException $e) {
    $_SESSION['mensaje_eventos']=$e->getMessage(); $_SESSION['tipo_eventos']='danger';
    if ($pagina === 'actualizar_evento') { $id=filter_var($_POST['id_evento'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); if ($id) $destino .= '&editar='.$id; }
} catch (Throwable $e) {
    error_log('PoliGestión eventos: '.$e->getMessage());
    $_SESSION['mensaje_eventos']='No se pudo completar la operación. Inténtalo nuevamente.'; $_SESSION['tipo_eventos']='danger';
}
header('Location: '.$destino); exit;
