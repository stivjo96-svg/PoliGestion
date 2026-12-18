<?php

class MovimientoFinanciero
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function listar()
    {
        $sql = "SELECT m.*, u.nombre_completo AS nombre_registrador,
                       a.nombre_completo AS nombre_aprobador
                FROM movimiento_financiero m
                INNER JOIN usuario u ON u.id_usuario = m.registrado_por
                LEFT JOIN usuario a ON a.id_usuario = m.aprobado_por
                ORDER BY m.fecha_movimiento DESC, m.id_movimiento DESC";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($datos, $idUsuario)
    {
        $sql = "INSERT INTO movimiento_financiero
                (id_pago, registrado_por, aprobado_por, tipo, categoria, concepto,
                 monto, fecha_movimiento, estado, observaciones)
                VALUES (NULL, :usuario, NULL, :tipo, :categoria, :concepto,
                        :monto, :fecha, 'Pendiente', :observaciones)";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            ':usuario' => $idUsuario,
            ':tipo' => $datos['tipo'],
            ':categoria' => $datos['categoria'],
            ':concepto' => $datos['concepto'],
            ':monto' => $datos['monto'],
            ':fecha' => $datos['fecha_movimiento'],
            ':observaciones' => $datos['observaciones'] !== '' ? $datos['observaciones'] : null
        ]);
    }

    public function resolver($idMovimiento, $estado, $idUsuario)
    {
        // Una única actualización condicional impide procesar dos veces el mismo movimiento.
        $sql = "UPDATE movimiento_financiero
                SET estado = :estado, aprobado_por = :aprobador
                WHERE id_movimiento = :id AND estado = 'Pendiente'";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            ':estado' => $estado,
            ':aprobador' => $estado === 'Aprobado' ? $idUsuario : null,
            ':id' => $idMovimiento
        ]);
        if ($consulta->rowCount() !== 1) {
            throw new DomainException('El movimiento no existe o ya fue procesado.');
        }
    }
}
