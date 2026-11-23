
<?php

class Usuario
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function buscarPorNombreUsuario($nombreUsuario)
    {
        $sql = "SELECT
                    u.id_usuario,
                    u.id_rol,
                    u.nombre_completo,
                    u.correo,
                    u.nombre_usuario,
                    u.contrasena,
                    u.estado,
                    r.nombre AS nombre_rol
                FROM usuario u
                INNER JOIN rol r
                    ON u.id_rol = r.id_rol
                WHERE u.nombre_usuario = :nombre_usuario
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bindParam(
            ':nombre_usuario',
            $nombreUsuario,
            PDO::PARAM_STR
        );

        $consulta->execute();

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

        // Obtener todos los usuarios registrados
    public function obtenerTodos()
    {
        $sql = "SELECT
                    u.id_usuario,
                    u.nombre_completo,
                    u.correo,
                    u.nombre_usuario,
                    u.estado,
                    r.nombre AS nombre_rol
                FROM usuario u
                INNER JOIN rol r
                    ON u.id_rol = r.id_rol
                ORDER BY u.id_usuario DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

        // Consultar todos los usuarios
    public function listar()
    {
        return $this->usuario->obtenerTodos();
    }
}
