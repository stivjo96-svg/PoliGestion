<?php
require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/MovimientoFinanciero.php';

class FinanzaController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new MovimientoFinanciero(Connection::connect());
    }

    public function listar()
    {
        return $this->modelo->listar();
    }

    public function guardar($entrada, $idUsuario)
    {
        $datos = [];
        foreach (['tipo', 'categoria', 'concepto', 'monto', 'fecha_movimiento', 'observaciones'] as $campo) {
            $valor = $entrada[$campo] ?? '';
            if (!is_string($valor)) {
                throw new DomainException('Los datos del movimiento no son válidos.');
            }
            $datos[$campo] = trim($valor);
        }
        if (!in_array($datos['tipo'], ['Ingreso', 'Egreso'], true)) {
            throw new DomainException('Selecciona un tipo de movimiento válido.');
        }
        foreach (['categoria' => 80, 'concepto' => 255] as $campo => $limite) {
            if ($datos[$campo] === '' || !preg_match('/^.{1,' . $limite . '}$/usD', $datos[$campo])) {
                throw new DomainException('Revisa la categoría y el concepto.');
            }
        }
        if (!preg_match('/^.{0,2000}$/usD', $datos['observaciones'])) {
            throw new DomainException('Las observaciones no deben superar 2000 caracteres.');
        }
        if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $datos['monto']) || (float)$datos['monto'] <= 0) {
            throw new DomainException('Ingresa un importe positivo con máximo dos decimales.');
        }
        $zona = new DateTimeZone('America/Guayaquil');
        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $datos['fecha_movimiento'], $zona);
        if (!$fecha || $fecha->format('Y-m-d') !== $datos['fecha_movimiento'] || $fecha > new DateTimeImmutable('today', $zona) || $datos['fecha_movimiento'] < '1000-01-01') {
            throw new DomainException('Selecciona una fecha válida que no sea futura.');
        }
        $this->modelo->guardar($datos, $idUsuario);
    }

    public function resolver($entrada, $idUsuario)
    {
        $id = filter_var($entrada['id_movimiento'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $estado = $entrada['nuevo_estado'] ?? '';
        if (!$id || !in_array($estado, ['Aprobado', 'Rechazado'], true)) {
            throw new DomainException('La acción solicitada no es válida.');
        }
        $this->modelo->resolver($id, $estado, $idUsuario);
    }
}
