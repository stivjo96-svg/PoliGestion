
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

    // Registrar un nuevo usuario
    public function guardar($datos)
    {
        return $this->usuario->guardar($datos);
    }

    // Crear cuenta de acceso para un cliente existente
public function crearCuentaCliente($datos, $idCliente)
{
    return $this->usuario->crearCuentaCliente($datos, $idCliente);
}

    // Consultar un usuario por su ID
    public function buscarPorId($id)
    {
        return $this->usuario->buscarPorId($id);
    }

    // Actualizar los datos de un usuario
    public function actualizar($datos)
    {
        return $this->usuario->actualizar($datos);
    }

    // Cambiar el estado de un usuario
    public function cambiarEstado($id, $estado)
    {
        return $this->usuario->cambiarEstado($id, $estado);
    }
}