
<?php

class Dashboard
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    // CONTAR RESERVACIONES ACTIVAS
    public function contarReservasActivas()
    {
        $ahora = new DateTimeImmutable(
            'now',
            new DateTimeZone('America/Guayaquil')
        );

        $sql = "SELECT COUNT(*)
                FROM reserva
                WHERE estado = 'Confirmada'
                AND (
                    fecha_reserva > :fecha1
                    OR (
                        fecha_reserva = :fecha2
                        AND hora_fin > :hora
                    )
                )";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':fecha1' => $ahora->format('Y-m-d'),
            ':fecha2' => $ahora->format('Y-m-d'),
            ':hora' => $ahora->format('H:i:s')
        ]);

        return (int) $consulta->fetchColumn();
    }

    // CONTAR USUARIOS REGISTRADOS
    public function contarUsuarios()
    {
        $sql = "SELECT COUNT(*) FROM usuario";

        $consulta = $this->conexion->query($sql);

        return (int) $consulta->fetchColumn();
    }

    // CALCULAR INGRESOS DEL MES
    public function obtenerIngresosMes()
    {
        $ahora = new DateTimeImmutable(
            'now',
            new DateTimeZone('America/Guayaquil')
        );

        $inicio = $ahora->modify('first day of this month');
        $fin = $ahora->modify('first day of next month');

        $sql = "SELECT COALESCE(SUM(monto), 0)
                FROM movimiento_financiero
                WHERE tipo = 'Ingreso'
                AND estado = 'Aprobado'
                AND fecha_movimiento >= :inicio
                AND fecha_movimiento < :fin";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':inicio' => $inicio->format('Y-m-d'),
            ':fin' => $fin->format('Y-m-d')
        ]);

        return (float) $consulta->fetchColumn();
    }

    // CONTAR NOVEDADES SIN RESOLVER
    public function contarNovedades()
    {
        $sql = "SELECT COUNT(*)
                FROM novedad
                WHERE estado IN (
                    'Registrada',
                    'En seguimiento'
                )";

        $consulta = $this->conexion->query($sql);

        return (int) $consulta->fetchColumn();
    }

    // CONSULTAR PRÓXIMAS RESERVACIONES
    public function obtenerProximasReservas()
    {
        $ahora = new DateTimeImmutable(
            'now',
            new DateTimeZone('America/Guayaquil')
        );

        $sql = "SELECT
                    r.id_reserva,
                    r.fecha_reserva,
                    r.hora_inicio,
                    r.hora_fin,
                    r.estado,
                    i.nombre AS instalacion
                FROM reserva r
                INNER JOIN instalacion i
                    ON r.id_instalacion = i.id_instalacion
                WHERE r.estado = 'Confirmada'
                AND (
                    r.fecha_reserva > :fecha1
                    OR (
                        r.fecha_reserva = :fecha2
                        AND r.hora_inicio >= :hora
                    )
                )
                ORDER BY
                    r.fecha_reserva ASC,
                    r.hora_inicio ASC,
                    r.id_reserva ASC
                LIMIT 5";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':fecha1' => $ahora->format('Y-m-d'),
            ':fecha2' => $ahora->format('Y-m-d'),
            ':hora' => $ahora->format('H:i:s')
        ]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
