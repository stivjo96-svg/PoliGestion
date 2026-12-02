<?php

class Cliente
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    // Obtener todos los clientes
    public function obtenerTodos()
    {
        $sql = "SELECT
                    id_cliente,
                    id_usuario,
                    cedula,
                    nombres,
                    apellidos,
                    telefono,
                    correo,
                    direccion,
                    estado,
                    fecha_registro
                FROM cliente
                ORDER BY apellidos ASC, nombres ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener clientes activos que todavía no tienen cuenta de acceso
    public function obtenerSinCuenta()
    {
        $sql = "SELECT
                    id_cliente,
                    cedula,
                    nombres,
                    apellidos,
                    correo
                FROM cliente
                WHERE id_usuario IS NULL
                AND estado = 'Activo'
                ORDER BY apellidos ASC, nombres ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar cliente por su ID
    public function buscarPorId($id)
    {
        $sql = "SELECT *
                FROM cliente
                WHERE id_cliente = :id
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([':id' => $id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Buscar cliente por el ID de su cuenta de usuario
public function buscarPorUsuario($idUsuario)
{
    $sql = "SELECT *
            FROM cliente
            WHERE id_usuario = :id_usuario
            LIMIT 1";

    $consulta = $this->conexion->prepare($sql);

    $consulta->execute([
        ':id_usuario' => $idUsuario
    ]);

    return $consulta->fetch(PDO::FETCH_ASSOC);
}

    // Buscar cliente por cédula
    public function buscarPorCedula($cedula)
    {
        $sql = "SELECT
                    id_cliente,
                    id_usuario,
                    cedula,
                    nombres,
                    apellidos,
                    telefono,
                    correo,
                    direccion,
                    estado
                FROM cliente
                WHERE cedula = :cedula
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([':cedula' => $cedula]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Registrar un nuevo cliente
    public function guardar($datos)
    {
        $sql = "INSERT INTO cliente (
                    id_usuario,
                    cedula,
                    nombres,
                    apellidos,
                    telefono,
                    correo,
                    direccion
                ) VALUES (
                    :id_usuario,
                    :cedula,
                    :nombres,
                    :apellidos,
                    :telefono,
                    :correo,
                    :direccion
                )";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id_usuario' => $datos['id_usuario'] ?? null,
            ':cedula' => $datos['cedula'],
            ':nombres' => $datos['nombres'],
            ':apellidos' => $datos['apellidos'],
            ':telefono' => $datos['telefono'] ?: null,
            ':correo' => $datos['correo'] ?: null,
            ':direccion' => $datos['direccion'] ?: null
        ]);
    }

    // Actualizar información de un cliente
    public function actualizar($id, $datos)
    {
        $sql = "UPDATE cliente SET
                    cedula = :cedula,
                    nombres = :nombres,
                    apellidos = :apellidos,
                    telefono = :telefono,
                    correo = :correo,
                    direccion = :direccion
                WHERE id_cliente = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id' => $id,
            ':cedula' => $datos['cedula'],
            ':nombres' => $datos['nombres'],
            ':apellidos' => $datos['apellidos'],
            ':telefono' => $datos['telefono'] ?: null,
            ':correo' => $datos['correo'] ?: null,
            ':direccion' => $datos['direccion'] ?: null
        ]);
    }
}
