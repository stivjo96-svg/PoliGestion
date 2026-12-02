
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

    // Buscar cliente mediante su cuenta de usuario
public function obtenerClientePorUsuario($idUsuario)
{
    $sql = "SELECT
                id_cliente,
                cedula,
                nombres,
                apellidos,
                correo
            FROM cliente
            WHERE id_usuario = :id_usuario
              AND estado = 'Activo'
            LIMIT 1";

    $consulta = $this->conexion->prepare($sql);

    $consulta->execute([
        ':id_usuario' => $idUsuario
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

    // Verificar si existe una reserva en el mismo horario
public function existeConflictoHorario(
    $idInstalacion,
    $fecha,
    $horaInicio,
    $horaFin
) {
    $sql = "SELECT COUNT(*)
            FROM reserva
            WHERE id_instalacion = :id_instalacion
              AND fecha_reserva = :fecha
              AND estado IN ('Pendiente', 'Confirmada')
              AND hora_inicio < :hora_fin
              AND hora_fin > :hora_inicio";

    $consulta = $this->conexion->prepare($sql);

    $consulta->execute([
        ':id_instalacion' => $idInstalacion,
        ':fecha' => $fecha,
        ':hora_inicio' => $horaInicio,
        ':hora_fin' => $horaFin
    ]);

    return (int) $consulta->fetchColumn() > 0;
}
// Verificar que la tarifa pertenezca a la instalación
public function validarTarifaInstalacion($idTarifa, $idInstalacion)
{
    $sql = "SELECT COUNT(*)
            FROM tarifa t
            INNER JOIN instalacion i
                ON t.id_instalacion = i.id_instalacion
            WHERE t.id_tarifa = :id_tarifa
              AND t.id_instalacion = :id_instalacion
              AND i.es_reservable = 1
              AND i.estado = 'Disponible'";

    $consulta = $this->conexion->prepare($sql);

    $consulta->execute([
        ':id_tarifa' => $idTarifa,
        ':id_instalacion' => $idInstalacion
    ]);

    return (int) $consulta->fetchColumn() > 0;
}
// Registrar solicitud de reserva de un cliente
public function guardarSolicitudCliente($idCliente, $datos)
{
        // Validar fecha y horario
    $fechaActual = date('Y-m-d');
    $horaActual = date('H:i:s');

    if ($datos['fecha_reserva'] < $fechaActual) {
        throw new Exception(
            'No puedes solicitar una reserva en una fecha pasada.'
        );
    }

    if ($datos['hora_inicio'] >= $datos['hora_fin']) {
        throw new Exception(
            'La hora de finalización debe ser posterior a la hora de inicio.'
        );
    }

    if (
        $datos['fecha_reserva'] === $fechaActual &&
        $datos['hora_inicio'] <= $horaActual
    ) {
        throw new Exception(
            'No puedes solicitar un horario que ya comenzó.'
        );
    }
    // Validar que el cliente exista y esté activo
    $sql = "SELECT COUNT(*)
            FROM cliente
            WHERE id_cliente = :id_cliente
              AND estado = 'Activo'";

    $consulta = $this->conexion->prepare($sql);
    $consulta->execute([
        ':id_cliente' => $idCliente
    ]);

    if ((int) $consulta->fetchColumn() === 0) {
        throw new Exception('El cliente no está registrado o está inactivo.');
    }

    // Verificar que la instalación y tarifa sean válidas
    if (!$this->validarTarifaInstalacion(
        $datos['id_tarifa'],
        $datos['id_instalacion']
    )) {
        throw new Exception('La instalación o tarifa seleccionada no es válida.');
    }

    // Comprobar que no exista un cruce de horarios
    if ($this->existeConflictoHorario(
        $datos['id_instalacion'],
        $datos['fecha_reserva'],
        $datos['hora_inicio'],
        $datos['hora_fin']
    )) {
        throw new Exception('La instalación ya tiene una reserva en ese horario.');
    }

    // Guardar la solicitud como pendiente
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
        ':id_cliente' => $idCliente,
        ':id_instalacion' => $datos['id_instalacion'],
        ':id_tarifa' => $datos['id_tarifa'],
        ':fecha_reserva' => $datos['fecha_reserva'],
        ':hora_inicio' => $datos['hora_inicio'],
        ':hora_fin' => $datos['hora_fin'],
        ':observaciones' => $datos['observaciones']
    ]);
}
// Consultar las reservaciones de un cliente específico

    // Consultar las reservaciones de un cliente específico
    public function obtenerPorCliente($idCliente)
    {
        $sql = "SELECT
                    r.id_reserva,
                    r.id_instalacion,
                    r.id_tarifa,
                    r.fecha_reserva,
                    r.hora_inicio,
                    r.hora_fin,
                    r.estado,
                    r.observaciones,
                    r.fecha_solicitud,
                    i.nombre AS nombre_instalacion,
                    t.valor AS valor_tarifa,
                    t.unidad_cobro
                FROM reserva r
                INNER JOIN instalacion i
                    ON r.id_instalacion = i.id_instalacion
                INNER JOIN tarifa t
                    ON r.id_tarifa = t.id_tarifa
                WHERE r.id_cliente = :id_cliente
                ORDER BY r.fecha_reserva DESC,
                         r.hora_inicio ASC";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':id_cliente' => $idCliente
        ]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

// Confirmar o rechazar una solicitud de reserva
public function cambiarEstado($idReserva, $nuevoEstado)
{
    if (!in_array($nuevoEstado, ['Confirmada', 'Rechazada'], true)) {
        throw new Exception('El estado solicitado no es válido.');
    }

    try {

        $this->conexion->beginTransaction();

        // Obtener la reserva y bloquear su instalación
        $sql = "SELECT id_instalacion
                FROM reserva
                WHERE id_reserva = :id_reserva
                  AND estado = 'Pendiente'
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            ':id_reserva' => $idReserva
        ]);

        $reserva = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$reserva) {
            throw new Exception(
                'La solicitud no existe o ya fue procesada.'
            );
        }

        // Bloquear la instalación durante la validación
        $sql = "SELECT id_instalacion
                FROM instalacion
                WHERE id_instalacion = :id_instalacion
                FOR UPDATE";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            ':id_instalacion' => $reserva['id_instalacion']
        ]);

        if (!$consulta->fetch(PDO::FETCH_ASSOC)) {
            throw new Exception('La instalación no existe.');
        }

        // Comprobar conflictos únicamente al confirmar
        if ($nuevoEstado === 'Confirmada') {

            $sql = "SELECT COUNT(*)
                    FROM reserva actual
                    INNER JOIN reserva otra
                        ON actual.id_instalacion = otra.id_instalacion
                       AND actual.fecha_reserva = otra.fecha_reserva
                    WHERE actual.id_reserva = :id_reserva
                      AND otra.id_reserva <> actual.id_reserva
                      AND otra.estado = 'Confirmada'
                      AND otra.hora_inicio < actual.hora_fin
                      AND otra.hora_fin > actual.hora_inicio";

            $consulta = $this->conexion->prepare($sql);

            $consulta->execute([
                ':id_reserva' => $idReserva
            ]);

            if ((int) $consulta->fetchColumn() > 0) {
                throw new Exception(
                    'No se puede confirmar: existe otra reserva confirmada en ese horario.'
                );
            }
        }

        // Actualizar únicamente solicitudes pendientes
        $sql = "UPDATE reserva
                SET estado = :estado
                WHERE id_reserva = :id_reserva
                  AND estado = 'Pendiente'";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':estado' => $nuevoEstado,
            ':id_reserva' => $idReserva
        ]);

        if ($consulta->rowCount() !== 1) {
            throw new Exception(
                'No se pudo actualizar la solicitud.'
            );
        }

        $this->conexion->commit();

        return true;

    } catch (Throwable $e) {

        if ($this->conexion->inTransaction()) {
            $this->conexion->rollBack();
        }

        throw $e;
    }
}


    // Modificar una reservación desde la cuenta del cliente
    public function modificarReservaCliente($idReserva, $idCliente, $datos)
    {
        $zonaHoraria = new DateTimeZone('America/Guayaquil');
        $ahora = new DateTime('now', $zonaHoraria);

        try {
            $this->conexion->beginTransaction();

            // Consultar y bloquear la reserva del cliente
            $sql = "SELECT *
                    FROM reserva
                    WHERE id_reserva = :id_reserva
                      AND id_cliente = :id_cliente
                    FOR UPDATE";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                ':id_reserva' => $idReserva,
                ':id_cliente' => $idCliente
            ]);

            $reserva = $consulta->fetch(PDO::FETCH_ASSOC);

            if (!$reserva) {
                throw new Exception('La reservación no existe o no te pertenece.');
            }

            // Solo permitir modificar reservas pendientes o confirmadas
            if (!in_array($reserva['estado'], ['Pendiente', 'Confirmada'], true)) {
                throw new Exception('Esta reservación ya no se puede modificar.');
            }

            // Validar fecha y horas
            // Normalizar las horas recibidas desde el formulario
            $datos['hora_inicio'] .= ':00';
            $datos['hora_fin'] .= ':00';
            $fechaHoraInicio = DateTime::createFromFormat(
                '!Y-m-d H:i:s',
                $datos['fecha_reserva'] . ' ' . $datos['hora_inicio'],
                $zonaHoraria
            );

            $fechaHoraFin = DateTime::createFromFormat(
                '!Y-m-d H:i:s',
                $datos['fecha_reserva'] . ' ' . $datos['hora_fin'],
                $zonaHoraria
            );

            if (!$fechaHoraInicio || !$fechaHoraFin ||
                $fechaHoraInicio->format('Y-m-d H:i:s') !== $datos['fecha_reserva'] . ' ' . $datos['hora_inicio'] ||
                $fechaHoraFin->format('Y-m-d H:i:s') !== $datos['fecha_reserva'] . ' ' . $datos['hora_fin']) {
                throw new Exception('La fecha o el horario no son válidos.');
            }

            if ($fechaHoraFin <= $fechaHoraInicio) {
                throw new Exception('La hora de finalización debe ser posterior al inicio.');
            }

            // Exigir más de dos horas antes del inicio
            $limite = clone $ahora;
            $limite->modify('+2 hours');

            if ($fechaHoraInicio <= $limite) {
                throw new Exception('Solo puedes modificar una reserva con más de dos horas de anticipación.');
            }

            // Validar instalación y tarifa
            if (!$this->validarTarifaInstalacion(
                $datos['id_tarifa'],
                $datos['id_instalacion']
            )) {
                throw new Exception('La instalación o tarifa seleccionada no es válida.');
            }

            // Bloquear la instalación para evitar conflictos simultáneos
            $sql = "SELECT id_instalacion
                    FROM instalacion
                    WHERE id_instalacion = :id_instalacion
                    FOR UPDATE";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                ':id_instalacion' => $datos['id_instalacion']
            ]);

            if (!$consulta->fetch(PDO::FETCH_ASSOC)) {
                throw new Exception('La instalación no existe.');
            }

            // Comprobar conflictos excluyendo la propia reserva
            $sql = "SELECT COUNT(*)
                    FROM reserva
                    WHERE id_instalacion = :id_instalacion
                      AND fecha_reserva = :fecha
                      AND id_reserva <> :id_reserva
                      AND estado IN ('Pendiente', 'Confirmada')
                      AND hora_inicio < :hora_fin
                      AND hora_fin > :hora_inicio";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                ':id_instalacion' => $datos['id_instalacion'],
                ':fecha' => $datos['fecha_reserva'],
                ':id_reserva' => $idReserva,
                ':hora_inicio' => $datos['hora_inicio'],
                ':hora_fin' => $datos['hora_fin']
            ]);

            if ((int) $consulta->fetchColumn() > 0) {
                throw new Exception('La instalación ya tiene una reserva en ese horario.');
            }

            // Guardar los cambios y solicitar nueva aprobación
            $sql = "UPDATE reserva
                    SET id_instalacion = :id_instalacion,
                        id_tarifa = :id_tarifa,
                        fecha_reserva = :fecha_reserva,
                        hora_inicio = :hora_inicio,
                        hora_fin = :hora_fin,
                        observaciones = :observaciones,
                        estado = 'Pendiente'
                    WHERE id_reserva = :id_reserva
                      AND id_cliente = :id_cliente";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                ':id_instalacion' => $datos['id_instalacion'],
                ':id_tarifa' => $datos['id_tarifa'],
                ':fecha_reserva' => $datos['fecha_reserva'],
                ':hora_inicio' => $datos['hora_inicio'],
                ':hora_fin' => $datos['hora_fin'],
                ':observaciones' => $datos['observaciones'],
                ':id_reserva' => $idReserva,
                ':id_cliente' => $idCliente
            ]);

            $this->conexion->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }


    // Cancelar una reservación desde la cuenta del cliente
    public function cancelarReservaCliente($idReserva, $idCliente)
    {
        $zonaHoraria = new DateTimeZone('America/Guayaquil');
        $ahora = new DateTime('now', $zonaHoraria);

        try {
            $this->conexion->beginTransaction();

            // Consultar y bloquear la reserva del cliente
            $sql = "SELECT fecha_reserva, hora_inicio, estado
                    FROM reserva
                    WHERE id_reserva = :id_reserva
                      AND id_cliente = :id_cliente
                    FOR UPDATE";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                ':id_reserva' => $idReserva,
                ':id_cliente' => $idCliente
            ]);

            $reserva = $consulta->fetch(PDO::FETCH_ASSOC);

            if (!$reserva) {
                throw new Exception('La reservación no existe o no te pertenece.');
            }

            if (!in_array($reserva['estado'], ['Pendiente', 'Confirmada'], true)) {
                throw new Exception('Esta reservación no se puede cancelar.');
            }

            $fechaHoraInicio = new DateTime(
                $reserva['fecha_reserva'] . ' ' . $reserva['hora_inicio'],
                $zonaHoraria
            );

            $limite = clone $ahora;
            $limite->modify('+2 hours');

            if ($fechaHoraInicio <= $limite) {
                throw new Exception('Solo puedes cancelar una reserva con más de dos horas de anticipación.');
            }

            $sql = "UPDATE reserva
                    SET estado = 'Cancelada'
                    WHERE id_reserva = :id_reserva
                      AND id_cliente = :id_cliente
                      AND estado IN ('Pendiente', 'Confirmada')";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                ':id_reserva' => $idReserva,
                ':id_cliente' => $idCliente
            ]);

            if ($consulta->rowCount() !== 1) {
                throw new Exception('No se pudo cancelar la reservación.');
            }

            $this->conexion->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }

}
