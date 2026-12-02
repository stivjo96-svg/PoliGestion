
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

        // Buscar un usuario por su ID
    public function buscarPorId($id)
    {
        $sql = "SELECT
                    id_usuario,
                    id_rol,
                    nombre_completo,
                    correo,
                    nombre_usuario,
                    estado,
                    fecha_registro
                FROM usuario
                WHERE id_usuario = :id_usuario
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':id_usuario' => $id
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

        // Consultar todos los usuarios
       // Registrar un nuevo usuario
    public function guardar($datos)
    {
        $sql = "INSERT INTO usuario (
                    id_rol,
                    nombre_completo,
                    correo,
                    nombre_usuario,
                    contrasena,
                    estado
                ) VALUES (
                    :id_rol,
                    :nombre_completo,
                    :correo,
                    :nombre_usuario,
                    :contrasena,
                    'Activo'
                )";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([
            ':id_rol' => $datos['id_rol'],
            ':nombre_completo' => $datos['nombre_completo'],
            ':correo' => $datos['correo'],
            ':nombre_usuario' => $datos['nombre_usuario'],
            ':contrasena' => password_hash(
                $datos['clave'],
                PASSWORD_DEFAULT
            )
        ]);

        return true;
    }


    
    // Crear cuenta y vincularla con un cliente existente
    public function crearCuentaCliente($datos, $idCliente)
    {
        try {
            $this->conexion->beginTransaction();

            // Buscar y bloquear el registro del cliente
            $sql = "SELECT
                        id_cliente,
                        id_usuario,
                        nombres,
                        apellidos,
                        correo,
                        estado
                    FROM cliente
                    WHERE id_cliente = :id_cliente
                    FOR UPDATE";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                ':id_cliente' => $idCliente
            ]);

            $cliente = $consulta->fetch(PDO::FETCH_ASSOC);

            if (!$cliente) {
                throw new Exception('El cliente seleccionado no existe.');
            }

            if ($cliente['estado'] !== 'Activo') {
                throw new Exception('El cliente no está activo.');
            }

            if ($cliente['id_usuario'] !== null) {
                throw new Exception('Este cliente ya tiene una cuenta de acceso.');
            }

            // Comprobar correo y nombre de usuario
            $sql = "SELECT id_usuario
                    FROM usuario
                    WHERE correo = :correo
                    OR nombre_usuario = :nombre_usuario
                    LIMIT 1";

            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                ':correo' => $datos['correo'],
                ':nombre_usuario' => $datos['nombre_usuario']
            ]);

            if ($consulta->fetch(PDO::FETCH_ASSOC)) {
                throw new Exception(
                    'El correo o nombre de usuario ya está registrado.'
                );
            }

            // Crear cuenta con rol Cliente (rol 4)
            $nombreCompleto = trim(
                $cliente['nombres'] . ' ' . $cliente['apellidos']
            );

            $sql = "INSERT INTO usuario (
                        id_rol,
                        nombre_completo,
                        correo,
                        nombre_usuario,
                        contrasena,
                        estado
                    ) VALUES (
                        4,
                        :nombre_completo,
                        :correo,
                        :nombre_usuario,
                        :contrasena,
                        'Activo'
                    )";

            $consulta = $this->conexion->prepare($sql);

            $consulta->execute([
                ':nombre_completo' => $nombreCompleto,
                ':correo' => $datos['correo'],
                ':nombre_usuario' => $datos['nombre_usuario'],
                ':contrasena' => password_hash(
                    $datos['clave'],
                    PASSWORD_DEFAULT
                )
            ]);

            $idUsuario = $this->conexion->lastInsertId();

            // Vincular la cuenta con el cliente
            $sql = "UPDATE cliente
                    SET id_usuario = :id_usuario
                    WHERE id_cliente = :id_cliente
                    AND id_usuario IS NULL";

            $consulta = $this->conexion->prepare($sql);

            $consulta->execute([
                ':id_usuario' => $idUsuario,
                ':id_cliente' => $idCliente
            ]);

            if ($consulta->rowCount() !== 1) {
                throw new Exception(
                    'No se pudo vincular la cuenta con el cliente.'
                );
            }

            $this->conexion->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }



    // Actualizar los datos de un usuario
    public function actualizar($datos)
    {
        $sql = "UPDATE usuario SET
                    id_rol = :id_rol,
                    nombre_completo = :nombre_completo,
                    correo = :correo,
                    nombre_usuario = :nombre_usuario
                WHERE id_usuario = :id_usuario";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id_rol' => $datos['id_rol'],
            ':nombre_completo' => $datos['nombre_completo'],
            ':correo' => $datos['correo'],
            ':nombre_usuario' => $datos['nombre_usuario'],
            ':id_usuario' => $datos['id_usuario']
        ]);
    }

    // Cambiar el estado de un usuario
    public function cambiarEstado($id, $estado)
    {
        $sql = "UPDATE usuario
                SET estado = :estado
                WHERE id_usuario = :id_usuario";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':estado' => $estado,
            ':id_usuario' => $id
        ]);
    }
}