<?php

require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/Pago.php';

class PagoController
{
    private $pago;

    public function __construct()
    {
        $conexion = Connection::connect();
        $this->pago = new Pago($conexion);
    }

    // Las consultas del módulo comparten el mismo alcance por rol.
    private function instalacionesPermitidas($idRol)
    {
        $permisos = [1 => [1, 4, 5], 2 => [1], 3 => [4, 5]];
        return $permisos[(int) $idRol] ?? [];
    }

    public function listarReservasPendientesPago($idRol)
    {
        return $this->pago->obtenerReservasPendientesPago($this->instalacionesPermitidas($idRol));
    }

    public function listarHistorialPagos($idRol)
    {
        return $this->pago->obtenerHistorialPagos($this->instalacionesPermitidas($idRol));
    }

    // Consultar el detalle de una reservación
    public function obtenerReservaParaPago($idReserva)
    {
        return $this->pago->obtenerReservaParaPago($idReserva);
    }

    // Calcular el valor total de una reservación
    public function calcularTotalReserva($reserva)
    {
        return $this->pago->calcularTotalReserva($reserva);
    }

    // Registrar pago, recibo y movimiento financiero
public function registrarPago($idReserva, $idUsuario, $idRol)
{
    return $this->pago->registrarPago(
        (int) $idReserva,
        (int) $idUsuario,
        (int) $idRol
    );
}

}
