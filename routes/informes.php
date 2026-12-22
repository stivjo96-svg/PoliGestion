<?php
if(empty($_SESSION['id_usuario'])){header('Location: index.php?pagina=login');exit;}
if((int)($_SESSION['id_rol']??0)!==1){http_response_code(403);exit('Acceso denegado.');}
require_once __DIR__.'/../app/Controllers/InformeController.php';
if(empty($_SESSION['csrf_informes']))$_SESSION['csrf_informes']=bin2hex(random_bytes(32));
if(in_array($pagina,['informes','imprimir_informe','descargar_anexo_informe'],true)){
    if($_SERVER['REQUEST_METHOD']!=='GET'){http_response_code(405);exit;}
    try{
        $controlador=new InformeController();
        if($pagina==='descargar_anexo_informe')$controlador->descargar($_GET['id']??null);
        $informe=null;$finanzas=[];$actividad=[];$anexos=[];
        if(isset($_GET['id'])){$informe=$controlador->detalle($_GET['id']);$finanzas=$controlador->finanzas($informe);$anexos=$controlador->anexos($informe['id_informe']);$actividad=$controlador->actividad($informe);}
        if($pagina==='imprimir_informe'){if(!$informe)throw new DomainException('Selecciona un informe.');require __DIR__.'/../app/Views/informes/imprimir.php';return;}
        $informes=$controlador->listar();require __DIR__.'/../app/Views/informes/index.php';return;
    }catch(DomainException $e){http_response_code(404);exit(htmlspecialchars($e->getMessage(),ENT_QUOTES,'UTF-8'));}
    catch(Throwable $e){error_log('PoliGestión informes: '.$e->getMessage());http_response_code(500);exit('No se pudo consultar el informe.');}
}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
$token=$_POST['csrf_informes']??'';if(!is_string($token)||!hash_equals($_SESSION['csrf_informes'],$token)){http_response_code(403);exit('Solicitud inválida. Si adjuntaste archivos, revisa el límite de carga.');}
$id=filter_var($_POST['id_informe']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])?:null;
try{
    $controlador=new InformeController();$usuario=(int)$_SESSION['id_usuario'];
    switch($pagina){
        case 'crear_informe':$id=$controlador->crear($_POST,$usuario);$mensaje='Informe del periodo abierto.';break;
        case 'guardar_informe':$id=$controlador->guardar($_POST,false);$mensaje='Borrador guardado correctamente.';break;
        case 'aprobar_informe':$id=$controlador->guardar($_POST,true);$mensaje='Informe aprobado. Los resultados quedaron guardados.';break;
        case 'adjuntar_informe':$id=$controlador->adjuntar($_POST,$_FILES,$usuario);$mensaje='Anexos guardados correctamente.';break;
        default:http_response_code(404);exit;
    }
    unset($_SESSION['csrf_informes']);$_SESSION['mensaje_informes']=$mensaje;$_SESSION['tipo_informes']='success';
}catch(DomainException $e){$_SESSION['mensaje_informes']=$e->getMessage();$_SESSION['tipo_informes']='danger';
    // Preservar textos escritos cuando la aprobación o guardado no se completa.
    if($id&&in_array($pagina,['guardar_informe','aprobar_informe'],true)){$b=[];foreach(InformeMensual::CAMPOS as $k=>$label){$v=$_POST[$k]??'';if(is_string($v)&&strlen($v)<=24000&&preg_match('//u',$v))$b[$k]=$v;}$_SESSION['textos_informes']=['id'=>$id,'textos'=>$b];}
}catch(Throwable $e){error_log('PoliGestión informes: '.$e->getMessage());$_SESSION['mensaje_informes']='No se pudo completar la operación. Revisa el registro de errores.';$_SESSION['tipo_informes']='danger';
    if($id&&in_array($pagina,['guardar_informe','aprobar_informe'],true)){$b=[];foreach(InformeMensual::CAMPOS as $k=>$label){$v=$_POST[$k]??'';if(is_string($v)&&strlen($v)<=24000&&preg_match('//u',$v))$b[$k]=$v;}$_SESSION['textos_informes']=['id'=>$id,'textos'=>$b];}
}
header('Location: index.php?pagina=informes'.($id?'&id='.$id:''));exit;
