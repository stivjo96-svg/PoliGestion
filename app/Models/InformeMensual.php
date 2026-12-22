<?php
class InformeMensual
{
    public const CAMPOS = [
        'resumen_ejecutivo'=>'Resumen ejecutivo', 'marco_general'=>'Marco general',
        'avances_gestion'=>'Avances de gestión', 'mantenimiento_infraestructura'=>'Mantenimiento de infraestructura',
        'impacto_social'=>'Impacto social', 'dificultades_acciones'=>'Dificultades y acciones',
        'conclusiones'=>'Conclusiones', 'recomendaciones'=>'Recomendaciones'
    ];
    private $db;
    public function __construct($conexion) { $this->db=$conexion; }
    public function listar() {
        return $this->db->query('SELECT i.*,u.nombre_completo AS autor FROM informe_mensual i JOIN usuario u ON u.id_usuario=i.creado_por ORDER BY i.anio DESC,i.mes DESC')->fetchAll(PDO::FETCH_ASSOC);
    }
    public function buscar($id,$bloquear=false) {
        $q=$this->db->prepare('SELECT i.*,u.nombre_completo AS autor FROM informe_mensual i JOIN usuario u ON u.id_usuario=i.creado_por WHERE i.id_informe=?'.($bloquear?' FOR UPDATE':''));
        $q->execute([$id]); return $q->fetch(PDO::FETCH_ASSOC);
    }
    public function crear($mes,$anio,$usuario) {
        // UNIQUE(mes,anio) garantiza un informe por periodo incluso con solicitudes simultáneas.
        $q=$this->db->prepare('INSERT INTO informe_mensual(mes,anio,creado_por) VALUES (?,?,?) ON DUPLICATE KEY UPDATE id_informe=LAST_INSERT_ID(id_informe)');
        $q->execute([$mes,$anio,$usuario]); return (int)$this->db->lastInsertId();
    }
    public static function periodo($mes,$anio) {
        $inicio=sprintf('%04d-%02d-01',$anio,$mes);
        return [$inicio,(new DateTimeImmutable($inicio))->modify('+1 month')->format('Y-m-d')];
    }
    public function finanzas($mes,$anio) {
        $rango=self::periodo($mes,$anio);
        $q=$this->db->prepare("SELECT COALESCE(SUM(CASE WHEN estado='Aprobado' AND tipo='Ingreso' THEN monto ELSE 0 END),0.00) AS ingresos, COALESCE(SUM(CASE WHEN estado='Aprobado' AND tipo='Egreso' THEN monto ELSE 0 END),0.00) AS egresos, COALESCE(SUM(CASE WHEN estado='Aprobado' THEN CASE WHEN tipo='Ingreso' THEN monto ELSE -monto END ELSE 0 END),0.00) AS resultado, COALESCE(SUM(CASE WHEN estado='Pendiente' THEN 1 ELSE 0 END),0) AS pendientes FROM movimiento_financiero WHERE fecha_movimiento>=? AND fecha_movimiento<?");
        $q->execute($rango); return $q->fetch(PDO::FETCH_ASSOC);
    }
    public function actividad($mes,$anio) {
        $rango=self::periodo($mes,$anio); $datos=[];
        $sqls=[
            'Reservaciones'=> 'SELECT estado,COUNT(*) AS cantidad FROM reserva WHERE fecha_reserva>=? AND fecha_reserva<? GROUP BY estado ORDER BY estado',
            'Eventos deportivos'=> 'SELECT estado,COUNT(*) AS cantidad FROM evento_deportivo WHERE fecha_inicio<? AND fecha_fin>? GROUP BY estado ORDER BY estado',
            'Novedades'=> 'SELECT estado,COUNT(*) AS cantidad FROM novedad WHERE fecha_novedad>=? AND fecha_novedad<? GROUP BY estado ORDER BY estado'
        ];
        foreach($sqls as $nombre=>$sql){$q=$this->db->prepare($sql);$q->execute($nombre==='Eventos deportivos'?array_reverse($rango):$rango);$datos[$nombre]=$q->fetchAll(PDO::FETCH_ASSOC);} return $datos;
    }
    private function borrador($id) {
        $r=$this->buscar($id,true);
        if(!$r || $r['estado']!=='Borrador') throw new DomainException('El informe no existe o ya fue aprobado.');
        return $r;
    }
    public function guardar($id,$textos,$aprobar) {
        try {
            $this->db->beginTransaction(); $r=$this->borrador($id);
            $f=$this->finanzas($r['mes'],$r['anio']);
            if($aprobar){
                foreach(self::CAMPOS as $campo=>$etiqueta) if($textos[$campo]==='') throw new DomainException('Completa el apartado: '.$etiqueta.'.');
                if((int)$f['pendientes']>0) throw new DomainException('Resuelve los movimientos financieros pendientes de este periodo antes de aprobar.');
            }
            $sets=[]; $args=[];
            foreach(self::CAMPOS as $campo=>$etiqueta){$sets[]=$campo.'=?';$args[]=$textos[$campo];}
            $q=$this->db->prepare('UPDATE informe_mensual SET '.implode(',',$sets).',total_ingresos=?,total_egresos=?,resultado_periodo=?,estado=? WHERE id_informe=? AND estado=\'Borrador\'');
            $q->execute(array_merge($args,[$f['ingresos'],$f['egresos'],$f['resultado'],$aprobar?'Aprobado':'Borrador',$id]));
            $this->db->commit();
        } catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public function anexos($id) {
        $q=$this->db->prepare("SELECT d.id_documento,d.nombre_archivo,d.tipo_archivo,d.fecha_carga FROM documento_respaldo d JOIN documento_relacion r ON r.id_documento=d.id_documento WHERE r.tipo_entidad='informe_mensual' AND r.id_registro=? ORDER BY d.id_documento");$q->execute([$id]);return $q->fetchAll(PDO::FETCH_ASSOC);
    }
    public function anexo($id) {
        $q=$this->db->prepare("SELECT d.* FROM documento_respaldo d JOIN documento_relacion r ON r.id_documento=d.id_documento JOIN informe_mensual i ON i.id_informe=r.id_registro WHERE r.tipo_entidad='informe_mensual' AND d.id_documento=? LIMIT 1");$q->execute([$id]);return $q->fetch(PDO::FETCH_ASSOC);
    }
    public function adjuntar($id,$usuario,$archivos) {
        try {
            $this->db->beginTransaction();$this->borrador($id);
            if(count($this->anexos($id))+count($archivos)>20) throw new DomainException('Se permiten hasta 20 anexos por informe.');
            $doc=$this->db->prepare('INSERT INTO documento_respaldo(nombre_archivo,ruta_archivo,tipo_archivo,descripcion,cargado_por) VALUES (?,?,?,?,?)');
            $rel=$this->db->prepare("INSERT INTO documento_relacion(id_documento,tipo_entidad,id_registro) VALUES (?,'informe_mensual',?)");
            foreach($archivos as $a){$doc->execute([$a['nombre'],$a['ruta'],$a['mime'],'Anexo de informe #'.$id,$usuario]);$rel->execute([(int)$this->db->lastInsertId(),$id]);}
            $this->db->commit();
        }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
}
