
<?php

require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/Dashboard.php';

class DashboardController
{
    private $dashboard;

    public function __construct()
    {
        $conexion = Connection::connect();

        $this->dashboard = new Dashboard($conexion);
    }

    public function obtenerEstadisticas()
    {
        return [
            'reservas_activas' =>
                $this->dashboard->contarReservasActivas(),

            'total_usuarios' =>
                $this->dashboard->contarUsuarios(),

            'ingresos_mes' =>
                $this->dashboard->obtenerIngresosMes(),

            'total_novedades' =>
                $this->dashboard->contarNovedades()
        ];
    }

    public function obtenerProximasReservas()
    {
        return $this->dashboard->obtenerProximasReservas();
    }
}
