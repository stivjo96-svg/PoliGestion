<?php
class PanelRol
{
    private $conexion;
    public function __construct($conexion) { $this->conexion = $conexion; }
    private function consultar($sql, $parametros = []) {
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    // El presidente solo puede consultar las dos instalaciones asignadas al club.
    public function reservasVoley() {
        return $this->consultar("SELECT r.id_reserva,r.fecha_reserva,r.hora_inicio,r.hora_fin,r.estado,
            CONCAT_WS(' ',c.nombres,c.apellidos) AS nombre_cliente,i.nombre AS nombre_instalacion,t.valor AS valor_tarifa
            FROM reserva r JOIN cliente c ON c.id_cliente=r.id_cliente
            JOIN instalacion i ON i.id_instalacion=r.id_instalacion JOIN tarifa t ON t.id_tarifa=r.id_tarifa
            WHERE r.id_instalacion IN (4,5) ORDER BY r.fecha_reserva DESC,r.hora_inicio ASC");
    }
    public function resumenPersonal($rol, $fecha, $hora) {
        if (!in_array($rol,[2,3],true)) { throw new InvalidArgumentException('Rol no permitido.'); }
        $filtro = $rol === 3 ? ' AND r.id_instalacion IN (4,5)' : '';
        $conteos = $this->consultar("SELECT r.estado,COUNT(*) AS cantidad FROM reserva r WHERE 1=1 $filtro GROUP BY r.estado");
        $proximas = $this->consultar("SELECT r.fecha_reserva,r.hora_inicio,r.hora_fin,r.estado,i.nombre AS instalacion
            FROM reserva r JOIN instalacion i ON i.id_instalacion=r.id_instalacion
            WHERE r.estado IN ('Pendiente','Confirmada') AND (r.fecha_reserva > ? OR (r.fecha_reserva = ? AND r.hora_fin > ?)) $filtro
            ORDER BY r.fecha_reserva,r.hora_inicio LIMIT 8",[$fecha,$fecha,$hora]);
        return ['conteos'=>$conteos,'proximas'=>$proximas];
    }
    // Solo intervalos ocupados; nunca se exponen nombres, cédulas ni IDs de clientes.
    public function horariosOcupados($idInstalacion,$fecha) {
        return $this->consultar("SELECT r.hora_inicio,r.hora_fin FROM reserva r JOIN instalacion i ON i.id_instalacion=r.id_instalacion
            WHERE r.id_instalacion=? AND r.fecha_reserva=? AND i.es_reservable=1 AND i.estado='Disponible'
            AND r.estado IN ('Pendiente','Confirmada') ORDER BY r.hora_inicio",[$idInstalacion,$fecha]);
    }
}
