
<?php

require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/Reserva.php';

class ReservaController
{
    private $reserva;

    public function __construct()
    {
        $conexion = Connection::connect();
        $this->reserva = new Reserva($conexion);
    }

    // Consultar todas las reservaciones
    public function listar()
    {
        return $this->reserva->obtenerTodas();
    }

    // Buscar una reservación por su ID
    public function buscarPorId($id)
    {
        return $this->reserva->buscarPorId($id);
    }

    // Registrar una nueva reservación
    public function guardar($datos)
    {
        return $this->reserva->guardar($datos);
    }

    // Registrar solicitud de reserva de un cliente
public function guardarSolicitudCliente($idCliente, $datos)
{
    return $this->reserva->guardarSolicitudCliente(
        $idCliente,
        $datos
    );
}

// Obtener cliente mediante su cuenta de usuario
public function obtenerClientePorUsuario($idUsuario)
{
    return $this->reserva->obtenerClientePorUsuario($idUsuario);
}

// Consultar reservaciones de un cliente
public function obtenerReservasPorCliente($idCliente)
{
    return $this->reserva->obtenerPorCliente($idCliente);
}
// Confirmar o rechazar una solicitud
public function cambiarEstado($idReserva, $nuevoEstado)
{
    return $this->reserva->cambiarEstado(
        $idReserva,
        $nuevoEstado
    );
}
// Modificar una reservación de un cliente
public function modificarReservaCliente($idReserva, $idCliente, $datos)
{
    return $this->reserva->modificarReservaCliente(
        $idReserva,
        $idCliente,
        $datos
    );
}
// Cancelar una reservación de un cliente
public function cancelarReservaCliente($idReserva, $idCliente)
{
    return $this->reserva->cancelarReservaCliente(
        $idReserva,
        $idCliente
    );
}
        // Consultar clientes
    public function obtenerClientes()
    {
        return $this->reserva->obtenerClientes();
    }

    // Consultar instalaciones reservables
    public function obtenerInstalaciones()
    {
        return $this->reserva->obtenerInstalacionesReservables();
    }

    // Consultar tarifas de una instalación
    public function obtenerTarifas($idInstalacion)
    {
        return $this->reserva->obtenerTarifasPorInstalacion($idInstalacion);
    }
}
