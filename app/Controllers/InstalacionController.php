<?php

require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/Instalacion.php';

class InstalacionController
{
    private $instalacion;

    public function __construct()
    {
        $conexion = Connection::connect();
        $this->instalacion = new Instalacion($conexion);
    }

    // Consultar todas las instalaciones
    public function listar()
    {
        $instalaciones = $this->instalacion->obtenerTodas();

        // Agrupar tarifas por instalación sin duplicar registros.
        $tarifasPorInstalacion = [];
        foreach ($this->instalacion->obtenerTarifasVigentes() as $tarifa) {
            $tarifasPorInstalacion[(int) $tarifa['id_instalacion']][] = $tarifa;
        }

        foreach ($instalaciones as &$instalacion) {
            $instalacion['tarifas'] =
                $tarifasPorInstalacion[(int) $instalacion['id_instalacion']] ?? [];
        }
        unset($instalacion);

        return $instalaciones;
    }

    // Buscar una instalación por su ID
    public function buscarPorId($id)
    {
        return $this->instalacion->buscarPorId($id);
    }

    // Registrar una instalación
    public function guardar($datos)
    {
        return $this->instalacion->guardar($datos);
    }

    // Actualizar una instalación
    public function actualizar($datos)
    {
        return $this->instalacion->actualizar($datos);
    }

    // Cambiar el estado de una instalación
    public function cambiarEstado($id, $estado)
    {
        return $this->instalacion->cambiarEstado($id, $estado);
    }
}
