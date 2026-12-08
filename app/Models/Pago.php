
<?php

class Pago
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }


    // Consultar reservaciones confirmadas sin pago,
    // filtradas por las instalaciones permitidas
    public function obtenerReservasPendientesPago($instalacionesPermitidas)
    {
        if (empty($instalacionesPermitidas)) {
            return [];
        }

        $marcadores = implode(
            ',',
            array_fill(0, count($instalacionesPermitidas), '?')
        );

        $sql = "SELECT
                    r.id_reserva,
                    r.id_instalacion,
                    r.fecha_reserva,
                    r.hora_inicio,
                    r.hora_fin,
                    CONCAT_WS(' ', c.nombres, c.apellidos) AS nombre_cliente,
                    i.nombre AS nombre_instalacion,
                    t.valor AS valor_tarifa,
                    t.unidad_cobro
                FROM reserva r
                INNER JOIN cliente c
                    ON r.id_cliente = c.id_cliente
                INNER JOIN instalacion i
                    ON r.id_instalacion = i.id_instalacion
                INNER JOIN tarifa t
                    ON r.id_tarifa = t.id_tarifa
                LEFT JOIN pago p
                    ON r.id_reserva = p.id_reserva
                WHERE r.estado = 'Confirmada'
                    AND p.id_pago IS NULL
                    AND r.id_instalacion IN ($marcadores)
                ORDER BY r.fecha_reserva ASC,
                    r.hora_inicio ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($instalacionesPermitidas);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }


// Consultar el detalle de una reservación para registrar su pago
public function obtenerReservaParaPago($idReserva)
{
    $sql = "SELECT
                r.id_reserva,
                r.id_cliente,
                r.id_instalacion
                r.fecha_reserva,
                r.hora_inicio,
                r.hora_fin,
                r.estado,
                CONCAT_WS(' ', c.nombres, c.apellidos) AS nombre_cliente,
                i.nombre AS nombre_instalacion,
                t.valor AS valor_tarifa,
                t.unidad_cobro,
                t.descuento_porcentaje
                t.descuento_porcentaje
            FROM reserva r
            INNER JOIN cliente c
                ON r.id_cliente = c.id_cliente
            INNER JOIN instalacion i
                ON r.id_instalacion = i.id_instalacion
            INNER JOIN tarifa t
                ON r.id_tarifa = t.id_tarifa
            WHERE r.id_reserva = :id_reserva
                AND r.estado = 'Confirmada'
            LIMIT 1";

    $consulta = $this->conexion->prepare($sql);
    $consulta->bindParam(':id_reserva', $idReserva, PDO::PARAM_INT);
    $consulta->execute();

    return $consulta->fetch(PDO::FETCH_ASSOC);
}

// Calcular el valor total de una reservación
public function calcularTotalReserva($reserva)
{
    $valorTarifa = (float) $reserva['valor_tarifa'];
    $unidadCobro = strtolower(trim($reserva['unidad_cobro']));

    $horaInicio = strtotime($reserva['hora_inicio']);
    $horaFin = strtotime($reserva['hora_fin']);

    $duracionHoras = ($horaFin - $horaInicio) / 3600;

    if ($unidadCobro === 'hora') {
        $total = $valorTarifa * $duracionHoras;
    } elseif ($unidadCobro === 'partido') {
        $total = $valorTarifa;
    } else {
        return false;
    }

    if (!empty($reserva['descuento_porcentaje'])) {
        $descuento = (float) $reserva['descuento_porcentaje'];
        $total -= $total * ($descuento / 100);
    }

    return round($total, 2);
}


    // Registrar pago, generar recibo y crear movimiento financiero
    public function registrarPago($idReserva, $idUsuario, $idRol)
    {
        $conexion = $this->conexion;

        try {
            $conexion->beginTransaction();

            // Consultar y bloquear la reservación
            $sql = "SELECT
                        r.id_reserva,
                        r.id_instalacion,
                        r.fecha_reserva,
                        r.hora_inicio,
                        r.hora_fin,
                        r.estado,
                        i.nombre AS nombre_instalacion,
                        t.valor AS valor_tarifa,
                        t.unidad_cobro,
                        t.descuento_porcentaje
                    FROM reserva r
                    INNER JOIN instalacion i
                        ON r.id_instalacion = i.id_instalacion
                    INNER JOIN tarifa t
                        ON r.id_tarifa = t.id_tarifa
                    WHERE r.id_reserva = :id_reserva
                    FOR UPDATE";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                ':id_reserva' => $idReserva
            ]);

            $reserva = $consulta->fetch(PDO::FETCH_ASSOC);

            if (!$reserva || $reserva['estado'] !== 'Confirmada') {
                throw new Exception(
                    'La reservación no existe o no está confirmada.'
                );
            }

            // Verificar instalación permitida según el rol
            $permisos = [
                1 => [1, 4, 5],
                2 => [1],
                3 => [4, 5]
            ];

            if (
                !isset($permisos[$idRol]) ||
                !in_array(
                    (int) $reserva['id_instalacion'],
                    $permisos[$idRol],
                    true
                )
            ) {
                throw new Exception(
                    'No tienes autorización para registrar este pago.'
                );
            }

            // Comprobar que no exista otro pago
            $sql = "SELECT id_pago
                    FROM pago
                    WHERE id_reserva = :id_reserva";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                ':id_reserva' => $idReserva
            ]);

            if ($consulta->fetch()) {
                throw new Exception(
                    'Esta reservación ya tiene un pago registrado.'
                );
            }

            // Calcular el importe
            $total = $this->calcularTotalReserva($reserva);

            if ($total === false || $total <= 0) {
                throw new Exception(
                    'No se pudo calcular un importe válido.'
                );
            }

            // Registrar el pago
            $sql = "INSERT INTO pago (
                        id_reserva,
                        monto,
                        metodo_pago,
                        estado,
                        fecha_pago,
                        registrado_por
                    ) VALUES (
                        :id_reserva,
                        :monto,
                        'Efectivo',
                        'Pagado',
                        NOW(),
                        :registrado_por
                    )";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                ':id_reserva' => $idReserva,
                ':monto' => $total,
                ':registrado_por' => $idUsuario
            ]);

            $idPago = (int) $conexion->lastInsertId();

            // Generar número único de recibo
            $numeroRecibo = 'REC-' . date('Ymd') . '-' .
                            str_pad($idPago, 6, '0', STR_PAD_LEFT);

            // Generar recibo
            $concepto = 'Pago de reservación - ' .
                        $reserva['nombre_instalacion'] .
                        ' - Reserva #' . $idReserva;

            $sql = "INSERT INTO recibo (
                        id_pago,
                        numero_recibo,
                        concepto,
                        monto
                    ) VALUES (
                        :id_pago,
                        :numero_recibo,
                        :concepto,
                        :monto
                    )";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                ':id_pago' => $idPago,
                ':numero_recibo' => $numeroRecibo,
                ':concepto' => $concepto,
                ':monto' => $total
            ]);

            // Determinar aprobación del movimiento financiero
            $estadoMovimiento = $idRol === 1
                ? 'Aprobado'
                : 'Pendiente';

            $aprobadoPor = $idRol === 1
                ? $idUsuario
                : null;

            // Registrar ingreso financiero
            $sql = "INSERT INTO movimiento_financiero (
                        id_pago,
                        registrado_por,
                        aprobado_por,
                        tipo,
                        categoria,
                        concepto,
                        monto,
                        fecha_movimiento,
                        estado
                    ) VALUES (
                        :id_pago,
                        :registrado_por,
                        :aprobado_por,
                        'Ingreso',
                        'Reservaciones',
                        :concepto,
                        :monto,
                        CURDATE(),
                        :estado
                    )";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                ':id_pago' => $idPago,
                ':registrado_por' => $idUsuario,
                ':aprobado_por' => $aprobadoPor,
                ':concepto' => $concepto,
                ':monto' => $total,
                ':estado' => $estadoMovimiento
            ]);

            $conexion->commit();

            return [
                'id_pago' => $idPago,
                'numero_recibo' => $numeroRecibo,
                'monto' => $total,
                'estado_movimiento' => $estadoMovimiento
            ];

        } catch (Throwable $e) {

            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }

            throw $e;
        }
    }

}
