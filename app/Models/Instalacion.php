<?php

class Instalacion
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    // Consultar todas las instalaciones
    public function obtenerTodas()
    {
        $sql = "SELECT *
                FROM instalacion
                ORDER BY id_instalacion ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Consultar las tarifas activas y vigentes de todas las instalaciones
    public function obtenerTarifasVigentes()
    {
        $fecha = (new DateTimeImmutable(
            'now', new DateTimeZone('America/Guayaquil')
        ))->format('Y-m-d');

        $sql = "SELECT id_tarifa, id_instalacion, valor, tipo_usuario,
                       unidad_cobro, descuento_porcentaje
                FROM tarifa
                WHERE estado = 'Activa'
                  AND fecha_inicio <= :fecha_inicio
                  AND (fecha_fin IS NULL OR fecha_fin >= :fecha_fin)
                ORDER BY id_instalacion, tipo_usuario, fecha_inicio DESC, id_tarifa";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            ':fecha_inicio' => $fecha,
            ':fecha_fin' => $fecha
        ]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar una instalación por su ID
    public function buscarPorId($id)
    {
        $sql = "SELECT *
                FROM instalacion
                WHERE id_instalacion = :id
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            ':id' => $id
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Registrar una nueva instalación
    public function guardar($datos)
    {
        $sql = "INSERT INTO instalacion (
                    nombre,
                    tipo,
                    descripcion,
                    largo,
                    ancho,
                    estado,
                    es_reservable,
                    observaciones
                ) VALUES (
                    :nombre,
                    :tipo,
                    :descripcion,
                    :largo,
                    :ancho,
                    :estado,
                    :es_reservable,
                    :observaciones
                )";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':nombre' => $datos['nombre'],
            ':tipo' => $datos['tipo'],
            ':descripcion' => $datos['descripcion'] ?: null,
            ':largo' => $datos['largo'] ?: null,
            ':ancho' => $datos['ancho'] ?: null,
            ':estado' => $datos['estado'],
            ':es_reservable' => $datos['es_reservable'],
            ':observaciones' => $datos['observaciones'] ?: null
        ]);
    }

    // Actualizar una instalación
    public function actualizar($datos)
    {
        $sql = "UPDATE instalacion SET
                    nombre = :nombre,
                    tipo = :tipo,
                    descripcion = :descripcion,
                    largo = :largo,
                    ancho = :ancho,
                    estado = :estado,
                    es_reservable = :es_reservable,
                    observaciones = :observaciones
                WHERE id_instalacion = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':nombre' => $datos['nombre'],
            ':tipo' => $datos['tipo'],
            ':descripcion' => $datos['descripcion'] ?: null,
            ':largo' => $datos['largo'] ?: null,
            ':ancho' => $datos['ancho'] ?: null,
            ':estado' => $datos['estado'],
            ':es_reservable' => $datos['es_reservable'],
            ':observaciones' => $datos['observaciones'] ?: null,
            ':id' => $datos['id_instalacion']
        ]);
    }

    // Cambiar el estado de una instalación
    public function cambiarEstado($id, $estado)
    {
        $sql = "UPDATE instalacion
                SET estado = :estado
                WHERE id_instalacion = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':estado' => $estado,
            ':id' => $id
        ]);
    }
}
