<?php
class Novedad
{
    private $conexion;
    public function __construct($conexion) { $this->conexion = $conexion; }
    public function instalaciones() {
        return $this->conexion->query('SELECT id_instalacion,nombre FROM instalacion ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
    }
    public function listar() {
        return $this->conexion->query('SELECT n.*, i.nombre AS nombre_instalacion, u.nombre_completo AS nombre_registrador FROM novedad n JOIN instalacion i ON i.id_instalacion=n.id_instalacion JOIN usuario u ON u.id_usuario=n.registrado_por ORDER BY n.fecha_novedad DESC,n.id_novedad DESC')->fetchAll(PDO::FETCH_ASSOC);
    }
    public function fotos() {
        $rows=$this->conexion->query("SELECT r.id_registro,d.id_documento,d.nombre_archivo FROM documento_relacion r JOIN documento_respaldo d ON d.id_documento=r.id_documento WHERE r.tipo_entidad='novedad' ORDER BY d.id_documento")->fetchAll(PDO::FETCH_ASSOC);
        $resultado=[]; foreach($rows as $row) $resultado[$row['id_registro']][]=$row; return $resultado;
    }
    public function foto($id) {
        $q=$this->conexion->prepare("SELECT d.* FROM documento_respaldo d JOIN documento_relacion r ON r.id_documento=d.id_documento JOIN novedad n ON n.id_novedad=r.id_registro WHERE r.tipo_entidad='novedad' AND d.id_documento=? LIMIT 1");
        $q->execute([$id]); return $q->fetch(PDO::FETCH_ASSOC);
    }
    public function guardar($datos,$usuario,$fotos) {
        $db=$this->conexion;
        try {
            $db->beginTransaction();
            $q=$db->prepare('SELECT id_instalacion FROM instalacion WHERE id_instalacion=?'); $q->execute([$datos['id_instalacion']]);
            if (!$q->fetchColumn()) throw new DomainException('La instalación no existe.');
            $q=$db->prepare("INSERT INTO novedad (id_instalacion,registrado_por,titulo,descripcion,estado,observaciones) VALUES (?,?,?,?,'Registrada',?)");
            $q->execute([$datos['id_instalacion'],$usuario,$datos['titulo'],$datos['descripcion'],$datos['observaciones']]);
            $id=(int)$db->lastInsertId();
            foreach($fotos as $foto) {
                $q=$db->prepare('INSERT INTO documento_respaldo (nombre_archivo,ruta_archivo,tipo_archivo,descripcion,cargado_por) VALUES (?,?,?,?,?)');
                $q->execute([$foto['nombre'],$foto['ruta'],$foto['mime'],'Fotografía de novedad #'.$id,$usuario]);
                $doc=(int)$db->lastInsertId();
                $q=$db->prepare("INSERT INTO documento_relacion (id_documento,tipo_entidad,id_registro) VALUES (?,'novedad',?)"); $q->execute([$doc,$id]);
            }
            $db->commit(); return $id;
        } catch(Throwable $e) { if($db->inTransaction()) $db->rollBack(); throw $e; }
    }
    public function seguimiento($id,$nuevo,$nota,$usuario) {
        $origen=['En seguimiento'=>['Registrada','En seguimiento'],'Resuelta'=>['Registrada','En seguimiento']];
        if(!isset($origen[$nuevo])) throw new DomainException('Estado no válido.');
        $marcas=implode(',',array_fill(0,count($origen[$nuevo]),'?'));
        $q=$this->conexion->prepare("UPDATE novedad SET estado=?, observaciones=CONCAT_WS('\n',NULLIF(observaciones,''),?) WHERE id_novedad=? AND estado IN ($marcas)");
        $fecha=(new DateTimeImmutable('now',new DateTimeZone('America/Guayaquil')))->format('d/m/Y H:i');
        $q->execute(array_merge([$nuevo,'['.$fecha.' · Usuario #'.$usuario.'] '.$nota,$id],$origen[$nuevo]));
        if($q->rowCount()!==1) throw new DomainException('La novedad no existe o ya fue resuelta.');
    }
}
