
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
