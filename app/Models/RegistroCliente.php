<?php

/**
 * Registro público: únicamente crea cuentas Cliente (rol 4).
 * No vincula registros existentes ni acepta roles o identificadores externos.
 */
class RegistroCliente
{
    private $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function crear(array $datos): void
    {
        // Preparar el hash antes de abrir la transacción.
        $hash = password_hash($datos['clave'], PASSWORD_DEFAULT);
        if ($hash === false) {
            throw new RuntimeException('No se pudo generar el hash.');
        }

        $this->conexion->beginTransaction();

        try {
            // Comprobar que el rol de cliente existe y se encuentra activo.
            $rol = $this->conexion->query(
                "SELECT id_rol FROM rol WHERE id_rol = 4
                 AND nombre = 'Cliente' AND estado = 'Activo'"
            );

            if (!$rol->fetchColumn()) {
                throw new RuntimeException('El rol Cliente no está disponible.');
            }

            // El rol se fija en el SQL: nunca procede del formulario.
            $usuario = $this->conexion->prepare(
                "INSERT INTO usuario
                    (id_rol, nombre_completo, correo, nombre_usuario, contrasena, estado)
                 VALUES (4, :nombre, :correo, :usuario, :contrasena, 'Activo')"
            );

            $usuario->execute([
                ':nombre' => $datos['nombres'] . ' ' . $datos['apellidos'],
                ':correo' => $datos['correo'],
                ':usuario' => $datos['nombre_usuario'],
                ':contrasena' => $hash
            ]);

            $idUsuario = (int) $this->conexion->lastInsertId();

            $cliente = $this->conexion->prepare(
                "INSERT INTO cliente
                    (id_usuario, cedula, nombres, apellidos, telefono, correo, direccion, estado)
                 VALUES (:id_usuario, :cedula, :nombres, :apellidos,
                         :telefono, :correo, :direccion, 'Activo')"
            );

            $cliente->execute([
                ':id_usuario' => $idUsuario,
                ':cedula' => $datos['cedula'],
                ':nombres' => $datos['nombres'],
                ':apellidos' => $datos['apellidos'],
                ':telefono' => $datos['telefono'] !== '' ? $datos['telefono'] : null,
                ':correo' => $datos['correo'],
                ':direccion' => $datos['direccion'] !== '' ? $datos['direccion'] : null
            ]);

            $this->conexion->commit();
        } catch (Throwable $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }
            throw $e;
        }
    }
}
