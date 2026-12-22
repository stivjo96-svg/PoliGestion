<?php
class EventoDeportivo
{
    private $conexion;
    public function __construct($conexion) { $this->conexion = $conexion; }

    public function listar()
    {
        $sql = 'SELECT e.*, u.nombre_completo AS nombre_creador FROM evento_deportivo e INNER JOIN usuario u ON u.id_usuario=e.creado_por ORDER BY e.fecha_inicio DESC, e.id_evento DESC';
        $q = $this->conexion->prepare($sql);
        $q->execute();
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }
    public function buscar($id)
    {
        $q = $this->conexion->prepare('SELECT * FROM evento_deportivo WHERE id_evento=:id');
        $q->execute([':id'=>$id]);
        return $q->fetch(PDO::FETCH_ASSOC);
    }
    public function guardar($datos, $usuario)
    {
        $q = $this->conexion->prepare("INSERT INTO evento_deportivo (titulo,descripcion,fecha_inicio,fecha_fin,lugar,responsable,estado,creado_por) VALUES (:titulo,:descripcion,:fecha_inicio,:fecha_fin,:lugar,:responsable,'Programado',:usuario)");
        $q->execute($datos + [':usuario'=>$usuario]);
    }
    public function actualizar($id, $datos)
    {
        $q = $this->conexion->prepare("UPDATE evento_deportivo SET titulo=:titulo,descripcion=:descripcion,fecha_inicio=:fecha_inicio,fecha_fin=:fecha_fin,lugar=:lugar,responsable=:responsable WHERE id_evento=:id AND estado='Programado'");
        $q->execute($datos + [':id'=>$id]);
        if ($q->rowCount() === 0) {
            $evento = $this->buscar($id);
            if (!$evento || $evento['estado'] !== 'Programado') throw new DomainException('Solo se pueden editar eventos programados.');
        }
    }
    public function cambiarEstado($id, $nuevo)
    {
        $origen = ['En curso'=>['Programado'], 'Finalizado'=>['En curso'], 'Cancelado'=>['Programado','En curso']];
        if (!isset($origen[$nuevo])) throw new DomainException('Estado no válido.');
        $marcas = implode(',',array_fill(0,count($origen[$nuevo]),'?'));
        $q = $this->conexion->prepare("UPDATE evento_deportivo SET estado=? WHERE id_evento=? AND estado IN ($marcas)");
        $q->execute(array_merge([$nuevo,$id],$origen[$nuevo]));
        if ($q->rowCount() !== 1) throw new DomainException('El evento no existe o no permite ese cambio de estado.');
    }
}
