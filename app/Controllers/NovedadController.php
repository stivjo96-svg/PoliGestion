<?php
require_once __DIR__.'/../Core/Database/Connection.php';
require_once __DIR__.'/../Models/Novedad.php';
class NovedadController
{
    private $modelo;
    private $directorio;
    public function __construct() {
        $this->modelo=new Novedad(Connection::connect());
        // En XAMPP: C:\xampp\poligestion-storage\novedades (fuera de htdocs).
        $this->directorio=dirname(__DIR__,4).DIRECTORY_SEPARATOR.'poligestion-storage'.DIRECTORY_SEPARATOR.'novedades';
    }
    public function listar(){return $this->modelo->listar();}
    public function instalaciones(){return $this->modelo->instalaciones();}
    public function fotos(){return $this->modelo->fotos();}
    private function texto($p,$k,$max,$requerido=false){
        $v=$p[$k]??''; if(!is_string($v)) throw new DomainException('Datos inválidos.'); $v=trim($v);
        $l=function_exists('mb_strlen')?mb_strlen($v,'UTF-8'):strlen($v);
        if(($requerido&&$v==='')||$l>$max) throw new DomainException('Revisa el campo '.str_replace('_',' ',$k).'.'); return $v;
    }
    private function id($v){$id=filter_var($v,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); if(!$id) throw new DomainException('Identificador inválido.'); return $id;}
    public function guardar($p,$archivos,$usuario){
        $datos=['id_instalacion'=>$this->id($p['id_instalacion']??null),'titulo'=>$this->texto($p,'titulo',150,true),'descripcion'=>$this->texto($p,'descripcion',4000,true),'observaciones'=>$this->texto($p,'observaciones',3000)];
        $fotos=[];
        try {
            $f=$archivos['fotos']??null;
            if($f!==null){
                if(!isset($f['error'],$f['tmp_name'],$f['name'])||!is_array($f['error'])||count($f['error'])>3) throw new DomainException('Adjunta como máximo tres fotos.');
                foreach($f['error'] as $k=>$error){
                    if($error===UPLOAD_ERR_NO_FILE) continue;
                    $tmp=$f['tmp_name'][$k]??'';
                    if($error!==UPLOAD_ERR_OK||!is_string($tmp)||!is_uploaded_file($tmp)||filesize($tmp)>3*1024*1024) throw new DomainException('Cada fotografía debe pesar máximo 3 MB y cargarse correctamente.');
                    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
                    $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
                    $info=@getimagesize($tmp);
                    if(!$ext||!$info||($info['mime']??'')!==$mime) throw new DomainException('Solo se permiten imágenes JPG, PNG o WEBP válidas.');
                    if(!is_dir($this->directorio)&&!mkdir($this->directorio,0750,true)&&!is_dir($this->directorio)) throw new RuntimeException('No se pudo crear el directorio privado.');
                    $ruta=bin2hex(random_bytes(24)).'.'.$ext;
                    $nombre=basename(str_replace('\\','/',(string)($f['name'][$k]??'foto')));
                    $nombre=preg_replace('/[\x00-\x1F\x7F]/u','',$nombre)?:'foto.'.$ext;
                    if(strlen($nombre)>240||!preg_match('//u',$nombre)) $nombre='foto.'.$ext;
                    if(!move_uploaded_file($tmp,$this->directorio.DIRECTORY_SEPARATOR.$ruta)) throw new RuntimeException('No se pudo guardar la foto.');
                    $fotos[]=['nombre'=>$nombre,'ruta'=>$ruta,'mime'=>$mime];
                }
            }
            return $this->modelo->guardar($datos,$usuario,$fotos);
        } catch(Throwable $e){foreach($fotos as $foto) @unlink($this->directorio.DIRECTORY_SEPARATOR.$foto['ruta']);throw $e;}
    }
    public function seguimiento($p,$usuario){$this->modelo->seguimiento($this->id($p['id_novedad']??null),$this->texto($p,'nuevo_estado',20,true),$this->texto($p,'nota_seguimiento',1500,true),$usuario);}
    public function mostrarFoto($id){
        $foto=$this->modelo->foto($this->id($id));
        if(!$foto||!preg_match('/\A[a-f0-9]{48}\.(jpg|png|webp)\z/',$foto['ruta_archivo'])||!in_array($foto['tipo_archivo'],['image/jpeg','image/png','image/webp'],true)){http_response_code(404);exit('Foto no encontrada.');}
        $ruta=$this->directorio.DIRECTORY_SEPARATOR.$foto['ruta_archivo'];
        if(!is_file($ruta)){http_response_code(404);exit('Foto no disponible.');}
        header('Content-Type: '.$foto['tipo_archivo']);header('X-Content-Type-Options: nosniff');header('Cache-Control: private, no-store');header('Content-Disposition: inline');header('Content-Length: '.filesize($ruta));readfile($ruta);exit;
    }
}
