<?php
require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/PanelRol.php';
class PanelRolController
{
    private $modelo;
    public function __construct() { $this->modelo = new PanelRol(Connection::connect()); }
    public function listarReservasVoley() { return $this->modelo->reservasVoley(); }
    public function resumenPersonal($rol) {
        $ahora = new DateTimeImmutable('now',new DateTimeZone('America/Guayaquil'));
        return $this->modelo->resumenPersonal((int)$rol,$ahora->format('Y-m-d'),$ahora->format('H:i:s'));
    }
    public function horariosOcupados($id,$fecha) { return $this->modelo->horariosOcupados($id,$fecha); }
}
