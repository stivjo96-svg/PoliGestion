<?php
require_once __DIR__.'/../Core/Database/Connection.php';
require_once __DIR__.'/../Models/InformeMensual.php';
class InformeController
{
    private $modelo;
    private $directorio;
    public function __construct(){
        $this->modelo=new InformeMensual(Connection::connect());
        $this->directorio=dirname(__DIR__,4).DIRECTORY_SEPARATOR.'poligestion-storage'.DIRECTORY_SEPARATOR.'informes';
    }
    public function listar(){return $this->modelo->listar();}
    public function id($v){$id=filter_var($v,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$id)throw new DomainException('Identificador inválido.');return $id;}
    public function detalle($id){
        $r=$this->modelo->buscar($this->id($id));if(!$r)throw new DomainException('Informe no encontrado.');return $r;
    }
    public function crear($p,$usuario){
        $mes=filter_var($p['mes']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>12]]);
        $anio=filter_var($p['anio']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>2000,'max_range'=>2100]]);
        if(!$mes||!$anio)throw new DomainException('Selecciona un periodo válido.');return $this->modelo->crear($mes,$anio,$usuario);
    }
    public function finanzas($r){
        if($r['estado']==='Aprobado')return ['ingresos'=>$r['total_ingresos'],'egresos'=>$r['total_egresos'],'resultado'=>$r['resultado_periodo'],'pendientes'=>0];
        return $this->modelo->finanzas($r['mes'],$r['anio']);
    }
    public function actividad($r){return $r['estado']==='Borrador'?$this->modelo->actividad($r['mes'],$r['anio']):[];}
    public function anexos($id){return $this->modelo->anexos($this->id($id));}
    public function guardar($p,$aprobar){
        $id=$this->id($p['id_informe']??null);$textos=[];
        foreach(InformeMensual::CAMPOS as $k=>$v){$t=$p[$k]??'';if(!is_string($t)||strlen($t)>24000||!preg_match('//u',$t))throw new DomainException('Texto no válido: '.$v.'.');$textos[$k]=trim($t);}
        $this->modelo->guardar($id,$textos,$aprobar);return $id;
    }
    public function adjuntar($p,$files,$usuario){
        $id=$this->id($p['id_informe']??null);$r=$this->detalle($id);if($r['estado']!=='Borrador')throw new DomainException('El informe ya está aprobado.');
        $f=$files['anexos']??null;if(!is_array($f)||!isset($f['error'],$f['tmp_name'],$f['name'])||!is_array($f['error'])||count($f['error'])>3)throw new DomainException('Selecciona de uno a tres archivos.');
        $guardados=[];
        try{
            foreach($f['error'] as $k=>$err){
                if($err===UPLOAD_ERR_NO_FILE)continue;
                $tmp=$f['tmp_name'][$k]??'';if($err!==UPLOAD_ERR_OK||!is_string($tmp)||!is_uploaded_file($tmp)||filesize($tmp)>5*1024*1024)throw new DomainException('Cada anexo debe cargarse correctamente y pesar hasta 5 MB.');
                $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);$ext=['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
                if(!$ext)throw new DomainException('Solo se admiten archivos PDF, JPG, PNG o WEBP.');
                if($ext!=='pdf'){$info=@getimagesize($tmp);if(!$info||($info['mime']??'')!==$mime)throw new DomainException('La imagen no es válida.');}
                if(!is_dir($this->directorio)&&!mkdir($this->directorio,0750,true)&&!is_dir($this->directorio))throw new RuntimeException('No se pudo crear el directorio privado.');
                $ruta=bin2hex(random_bytes(24)).'.'.$ext;
                $nombre=basename(str_replace('\\','/',(string)($f['name'][$k]??'')));$nombre=preg_replace('/[\x00-\x1F\x7F]/u','',$nombre)?:'anexo.'.$ext;
                if(strlen($nombre)>240||!preg_match('//u',$nombre))$nombre='anexo.'.$ext;
                if(!move_uploaded_file($tmp,$this->directorio.DIRECTORY_SEPARATOR.$ruta))throw new RuntimeException('No se pudo guardar el anexo.');
                $guardados[]=['nombre'=>$nombre,'ruta'=>$ruta,'mime'=>$mime];
            }
            if(!$guardados)throw new DomainException('Selecciona al menos un archivo.');
            $this->modelo->adjuntar($id,$usuario,$guardados);return $id;
        }catch(Throwable $e){foreach($guardados as $a)@unlink($this->directorio.DIRECTORY_SEPARATOR.$a['ruta']);throw $e;}
    }
    public function descargar($id){
        $a=$this->modelo->anexo($this->id($id));
        if(!$a||!preg_match('/\A[a-f0-9]{48}\.(pdf|jpg|png|webp)\z/',$a['ruta_archivo']))throw new DomainException('Anexo no encontrado.');
        $ruta=$this->directorio.DIRECTORY_SEPARATOR.$a['ruta_archivo'];if(!is_file($ruta))throw new DomainException('Archivo no disponible.');
        header('Content-Type: application/octet-stream');header('X-Content-Type-Options: nosniff');header('Cache-Control: private, no-store');
        header("Content-Disposition: attachment; filename=\"anexo.".pathinfo($ruta,PATHINFO_EXTENSION)."\"; filename*=UTF-8''".rawurlencode($a['nombre_archivo']));header('Content-Length: '.filesize($ruta));readfile($ruta);exit;
    }
}
