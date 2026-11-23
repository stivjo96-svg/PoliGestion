
<?php

require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/Usuario.php';

class UsuarioController
{
    private $usuario;

    public function __construct()
    {
        $conexion = Connection::connect();
        $this->usuario = new Usuario($conexion);
    }

    // Consultar todos los usuarios
    public function listar()
    {
        return $this->usuario->obtenerTodos();
    }
}
