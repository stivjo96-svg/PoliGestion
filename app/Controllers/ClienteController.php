
<?php

require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/Cliente.php';

class ClienteController
{
    private $cliente;

    public function __construct()
    {
        $conexion = Connection::connect();
        $this->cliente = new Cliente($conexion);
    }

    // Consultar todos los clientes
    public function listar()
    {
        return $this->cliente->obtenerTodos();
    }

    // Obtener clientes que todavía no tienen cuenta
public function obtenerSinCuenta()
{
    return $this->cliente->obtenerSinCuenta();
}

// Buscar cliente mediante su cuenta de usuario
public function buscarPorUsuario($idUsuario)
{
    return $this->cliente->buscarPorUsuario($idUsuario);
}

    // Buscar un cliente por su ID
    public function buscarPorId($id)
    {
        return $this->cliente->buscarPorId($id);
    }

    // Validar cédula ecuatoriana
    private function validarCedula($cedula)
    {
        if (!preg_match('/^[0-9]{10}$/', $cedula)) {
            return false;
        }

        $provincia = (int) substr($cedula, 0, 2);
        $tercerDigito = (int) $cedula[2];

        if ($provincia < 1 || $provincia > 24 || $tercerDigito > 5) {
            return false;
        }

        $suma = 0;

        for ($i = 0; $i < 9; $i++) {
            $valor = (int) $cedula[$i];

            if ($i % 2 === 0) {
                $valor *= 2;

                if ($valor > 9) {
                    $valor -= 9;
                }
            }

            $suma += $valor;
        }

        $digitoVerificador = (10 - ($suma % 10)) % 10;

        return $digitoVerificador === (int) $cedula[9];
    }

    // Registrar un nuevo cliente
    public function guardar($datos)
    {
        $cedula = trim($datos['cedula'] ?? '');
        $nombres = trim($datos['nombres'] ?? '');
        $apellidos = trim($datos['apellidos'] ?? '');

        if (
            !$this->validarCedula($cedula) ||
            $nombres === '' ||
            $apellidos === ''
        ) {
            return [
                'exito' => false,
                'mensaje' => 'La cédula no es válida o faltan campos obligatorios.'
            ];
        }

        // Comprobar si la cédula ya está registrada
        if ($this->cliente->buscarPorCedula($cedula)) {
            return [
                'exito' => false,
                'mensaje' => 'Ya existe un cliente registrado con esa cédula.'
            ];
        }

        try {
            $guardado = $this->cliente->guardar($datos);

            return [
                'exito' => $guardado,
                'mensaje' => $guardado
                    ? 'Cliente registrado correctamente.'
                    : 'No se pudo registrar el cliente.'
            ];

        } catch (PDOException $e) {
            return [
                'exito' => false,
                'mensaje' => 'No se pudo registrar el cliente. Verifique los datos.'
            ];
        }
    }

    // Actualizar información de un cliente
    public function actualizar($id, $datos)
    {
        $id = (int) $id;
        $cedula = trim($datos['cedula'] ?? '');
        $nombres = trim($datos['nombres'] ?? '');
        $apellidos = trim($datos['apellidos'] ?? '');

        if ($id <= 0 || !$this->cliente->buscarPorId($id)) {
            return [
                'exito' => false,
                'mensaje' => 'El cliente que intenta actualizar no existe.'
            ];
        }

        if (
            !$this->validarCedula($cedula) ||
            $nombres === '' ||
            $apellidos === ''
        ) {
            return [
                'exito' => false,
                'mensaje' => 'La cédula no es válida o faltan campos obligatorios.'
            ];
        }

        // Comprobar que la cédula no pertenezca a otro cliente
        $clienteExistente = $this->cliente->buscarPorCedula($cedula);

        if (
            $clienteExistente &&
            (int) $clienteExistente['id_cliente'] !== $id
        ) {
            return [
                'exito' => false,
                'mensaje' => 'Esa cédula ya pertenece a otro cliente.'
            ];
        }

        try {
            $actualizado = $this->cliente->actualizar($id, $datos);

            return [
                'exito' => $actualizado,
                'mensaje' => $actualizado
                    ? 'Cliente actualizado correctamente.'
                    : 'No se pudo actualizar el cliente.'
            ];

        } catch (PDOException $e) {
            return [
                'exito' => false,
                'mensaje' => 'No se pudo actualizar el cliente. Verifique los datos.'
            ];
        }
    }
}
