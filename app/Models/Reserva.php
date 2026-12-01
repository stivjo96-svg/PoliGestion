
<?php

class Reserva
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    // Consultar todas las reservaciones
    public function obtenerTodas()
    {
        $sql = "SELECT
                    r.id_reserva,
                    r.fecha_reserva,
                    r.hora_inicio,
                    r.hora_fin,
                    r.estado,
                    r.observaciones,
                    r.fecha_solicitud,
                    CONCAT_WS(' ', c.nombres, c.apellidos) AS nombre_cliente,
                    i.nombre AS nombre_instalacion,
                    t.valor AS valor_tarifa
                FROM reserva r
                INNER JOIN cliente c
                    ON r.id_cliente = c.id_cliente
                INNER JOIN instalacion i
                    ON r.id_instalacion = i.id_instalacion
                INNER JOIN tarifa t
                    ON r.id_tarifa = t.id_tarifa
                ORDER BY r.fecha_reserva DESC,
                    r.hora_inicio ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar una reservación por su ID
    public function buscarPorId($id)
    {
        $sql = "SELECT *
                FROM reserva
                WHERE id_reserva = :id_reserva
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':id_reserva' => $id
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Registrar una nueva reservación
    public function guardar($datos)
    {
        $sql = "INSERT INTO reserva (
                    id_cliente,
                    id_instalacion,
                    id_tarifa,
                    fecha_reserva,
                    hora_inicio,
                    hora_fin,
                    estado,
                    observaciones
                ) VALUES (
                    :id_cliente,
                    :id_instalacion,
                    :id_tarifa,
                    :fecha_reserva,
                    :hora_inicio,
                    :hora_fin,
                    'Pendiente',
                    :observaciones
                )";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id_cliente' => $datos['id_cliente'],
            ':id_instalacion' => $datos['id_instalacion'],
            ':id_tarifa' => $datos['id_tarifa'],
            ':fecha_reserva' => $datos['fecha_reserva'],
            ':hora_inicio' => $datos['hora_inicio'],
            ':hora_fin' => $datos['hora_fin'],
            ':observaciones' => $datos['observaciones']
        ]);
    }
        // Consultar clientes registrados
    public function obtenerClientes()
    {
        $sql = "SELECT
                    id_cliente,
                    nombres,
                    apellidos,
                    cedula
                FROM cliente
                ORDER BY apellidos ASC, nombres ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Consultar instalaciones disponibles para reservar
    public function obtenerInstalacionesReservables()
    {
        $sql = "SELECT
                    id_instalacion,
                    nombre
                FROM instalacion
                WHERE es_reservable = 1
                  AND estado = 'Disponible'
                ORDER BY nombre ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Consultar tarifas de una instalación
    public function obtenerTarifasPorInstalacion($idInstalacion)
    {
        $sql = "SELECT
                    id_tarifa,
                    valor,
                    tipo_usuario,
                    unidad_cobro
                FROM tarifa
                WHERE id_instalacion = :id_instalacion
                ORDER BY id_tarifa ASC";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':id_instalacion' => $idInstalacion
        ]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
