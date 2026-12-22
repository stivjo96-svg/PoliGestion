<?php

require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/RegistroCliente.php';

class RegistroClienteController
{
    private const CAMPOS = [
        'cedula', 'nombres', 'apellidos', 'telefono',
        'correo', 'direccion', 'nombre_usuario'
    ];

    public function registro(): void
    {
        // web.php ya inicia la sesión. Este control permite una integración segura.
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Una sesión existente no puede utilizar el registro público.
        if (isset($_SESSION['id_usuario'])) {
            $destinos = [1 => 'dashboard', 2 => 'panel_cuidador',
                         3 => 'panel_voley', 4 => 'panel_cliente'];
            $destino = $destinos[(int) ($_SESSION['id_rol'] ?? 0)] ?? 'logout';
            header('Location: index.php?pagina=' . $destino);
            exit;
        }

        header('Cache-Control: no-store');

        $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (!in_array($metodo, ['GET', 'POST'], true)) {
            http_response_code(405);
            header('Allow: GET, POST');
            exit('Método no permitido.');
        }

        if (empty($_SESSION['csrf_registro_cliente'])) {
            $_SESSION['csrf_registro_cliente'] = bin2hex(random_bytes(32));
        }

        $csrf = $_SESSION['csrf_registro_cliente'];
        $datos = array_fill_keys(self::CAMPOS, '');
        $errores = [];
        $exito = false;

        if ($metodo === 'GET') {
            $exito = !empty($_SESSION['registro_cliente_exitoso']);
            unset($_SESSION['registro_cliente_exitoso']);
        } else {
            $token = $_POST['csrf_token'] ?? '';
            if (!is_string($token) || !hash_equals($csrf, $token)) {
                http_response_code(403);
                $errores[] = 'La sesión del formulario expiró. Vuelve a intentarlo.';
            } else {
                foreach (self::CAMPOS as $campo) {
                    $valor = $_POST[$campo] ?? '';
                    // No procesar parámetros de tipo array ni valores excesivos.
                    if (!is_string($valor) || strlen($valor) > 1000) {
                        $errores[] = 'Los datos del formulario no son válidos.';
                        continue;
                    }
                    $datos[$campo] = trim($valor);
                }

                $clave = $_POST['clave'] ?? '';
                $confirmacion = $_POST['confirmar_clave'] ?? '';
                $errores = array_merge($errores, $this->validar($datos, $clave, $confirmacion));

                if (!$errores) {
                    try {
                        $modelo = new RegistroCliente(Connection::connect());
                        // No se copian otros campos enviados por el navegador.
                        $modelo->crear($datos + ['clave' => $clave]);

                        unset($_SESSION['csrf_registro_cliente']);
                        $_SESSION['registro_cliente_exitoso'] = true;
                        header('Location: index.php?pagina=registro_cliente', true, 303);
                        exit;
                    } catch (PDOException $e) {
                        // Las restricciones UNIQUE de la base de datos también
                        // protegen frente a solicitudes simultáneas.
                        if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                            $errores[] = 'No se pudo registrar la cuenta con esos datos. '
                                . 'Si ya estás registrado como cliente, contacta con el administrador.';
                        } else {
                            error_log('Error de registro de cliente. Código: ' . $e->getCode());
                            $errores[] = 'No se pudo completar el registro. Inténtalo más tarde.';
                        }
                    } catch (Throwable $e) {
                        error_log('Error interno durante el registro público.');
                        $errores[] = 'No se pudo completar el registro. Inténtalo más tarde.';
                    }
                }
            }
        }

        require __DIR__ . '/../Views/auth/registro_cliente.php';
    }

    private function textoValido(string $valor, int $maximo): bool
    {
        // Se valida longitud en caracteres Unicode y se excluyen caracteres de control.
        return preg_match('/\A.{1,' . $maximo . '}\z/us', $valor) === 1
            && preg_match('/\p{C}/u', $valor) === 0;
    }

    private function validar(array $datos, $clave, $confirmacion): array
    {
        $errores = [];

        if (!preg_match('/\A[0-9]{10}\z/', $datos['cedula'])) {
            $errores[] = 'La cédula debe contener 10 dígitos.';
        }
        if (!$this->textoValido($datos['nombres'], 100)
            || !$this->textoValido($datos['apellidos'], 100)
            || !$this->textoValido($datos['nombres'] . ' ' . $datos['apellidos'], 150)) {
            $errores[] = 'Ingresa nombres y apellidos válidos (máximo 150 caracteres en conjunto).';
        }
        if (strlen($datos['correo']) > 120
            || !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Ingresa un correo electrónico válido.';
        }
        if ($datos['telefono'] !== ''
            && !preg_match('/\A[0-9+() -]{7,15}\z/', $datos['telefono'])) {
            $errores[] = 'El teléfono debe contener entre 7 y 15 caracteres válidos.';
        }
        if ($datos['direccion'] !== '' && !$this->textoValido($datos['direccion'], 200)) {
            $errores[] = 'La dirección no es válida o excede los 200 caracteres.';
        }
        if (!preg_match('/\A[A-Za-z0-9_.-]{4,50}\z/', $datos['nombre_usuario'])) {
            $errores[] = 'El usuario debe tener de 4 a 50 caracteres: letras, números, punto, guion o guion bajo.';
        }

        if (!is_string($clave) || strlen($clave) > 72 || strpos($clave, "\0") !== false
            || preg_match('/\A.{12,}\z/us', $clave) !== 1) {
            $errores[] = 'La contraseña debe tener al menos 12 caracteres y no superar 72 bytes.';
        } elseif (!is_string($confirmacion) || $clave !== $confirmacion) {
            $errores[] = 'Las contraseñas no coinciden.';
        }

        return array_values(array_unique($errores));
    }
}
