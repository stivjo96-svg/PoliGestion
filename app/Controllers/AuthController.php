
<?php

require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/Usuario.php';

class AuthController
{
    private $usuario;
    public $error = '';

    public function __construct()
    {
        $conexion = Connection::connect();
        $this->usuario = new Usuario($conexion);
    }

    public function autenticar($nombreUsuario, $clave)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $usuario = $this->usuario
            ->buscarPorNombreUsuario($nombreUsuario);

        if (!$usuario) {
            $this->error = 'Usuario o contraseña incorrectos.';
            return false;
        }

        if ($usuario['estado'] !== 'Activo') {
            $this->error = 'La cuenta no está activa.';
            return false;
        }

        if (!password_verify($clave, $usuario['contrasena'])) {
            $this->error = 'Usuario o contraseña incorrectos.';
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre_completo'];
        $_SESSION['id_rol'] = $usuario['id_rol'];
        $_SESSION['rol'] = $usuario['nombre_rol'];

        return true;
    }
}
