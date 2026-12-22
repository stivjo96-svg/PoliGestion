<?php
if(empty($_SESSION['id_usuario'])){header('Location: index.php?pagina=login');exit;}
$rolNovedad=(int)($_SESSION['id_rol']??0);
if(!in_array($rolNovedad,[1,2],true)){http_response_code(403);exit('Acceso denegado.');}
require_once __DIR__.'/../app/Controllers/NovedadController.php';
if(empty($_SESSION['csrf_novedades'])) $_SESSION['csrf_novedades']=bin2hex(random_bytes(32));
if($pagina==='novedades'){
    $controlador=new NovedadController();$novedades=$controlador->listar();$instalaciones=$controlador->instalaciones();$fotosNovedades=$controlador->fotos();
    require __DIR__.'/../app/Views/novedades/index.php';return;
}
if($pagina==='foto_novedad'){
    if($_SERVER['REQUEST_METHOD']!=='GET'){http_response_code(405);exit;}
    try{(new NovedadController())->mostrarFoto($_GET['id']??null);}catch(DomainException $e){http_response_code(404);exit('Foto no encontrada.');}catch(Throwable $e){error_log($e->getMessage());http_response_code(500);exit('No se pudo abrir la foto.');}
}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Método no permitido.');}
if($pagina==='seguimiento_novedad'&&$rolNovedad!==1){http_response_code(403);exit('Acceso denegado.');}
$token=$_POST['csrf_novedades']??'';
if(!is_string($token)||!hash_equals($_SESSION['csrf_novedades'],$token)){http_response_code(403);exit('Solicitud inválida. Si adjuntaste fotos, revisa el límite de carga.');}
try{
    $controlador=new NovedadController();
    if($pagina==='guardar_novedad'){$controlador->guardar($_POST,$_FILES,(int)$_SESSION['id_usuario']);$mensaje='Novedad registrada correctamente.';}
    elseif($pagina==='seguimiento_novedad'){$controlador->seguimiento($_POST,(int)$_SESSION['id_usuario']);$mensaje='Seguimiento registrado correctamente.';}
    else{http_response_code(404);exit;}
    unset($_SESSION['csrf_novedades']);$_SESSION['mensaje_novedades']=$mensaje;$_SESSION['tipo_novedades']='success';
}catch(DomainException $e){$_SESSION['mensaje_novedades']=$e->getMessage();$_SESSION['tipo_novedades']='danger';}
catch(Throwable $e){error_log('PoliGestión novedades: '.$e->getMessage());$_SESSION['mensaje_novedades']='No se pudo completar la operación. Revisa la configuración y vuelve a intentar.';$_SESSION['tipo_novedades']='danger';}
header('Location: index.php?pagina=novedades');exit;
