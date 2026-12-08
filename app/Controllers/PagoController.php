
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

    // Consultar reservaciones pendientes de pago según el rol
public function listarReservasPendientesPago($idRol)
{
    $instalacionesPermitidas = [];

    switch ((int) $idRol) {

        case 1: // Administrador
            $instalacionesPermitidas = [1, 4, 5];
            break;

        case 2: // Cuidador
            $instalacionesPermitidas = [1];
            break;

        case 3: // Presidente Club de Vóley
            $instalacionesPermitidas = [4, 5];
            break;

        default:
            return [];
    }

    return $this->pago->obtenerReservasPendientesPago(
        $instalacionesPermitidas
    );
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
