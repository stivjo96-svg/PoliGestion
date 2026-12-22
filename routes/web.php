<?php

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/UsuarioController.php';
require_once __DIR__ . '/../app/Controllers/InstalacionController.php';
require_once __DIR__ . '/../app/Controllers/ReservaController.php';
require_once __DIR__ . '/../app/Controllers/ClienteController.php';
require_once __DIR__ . '/../app/Controllers/PagoController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pagina = $_GET['pagina'] ?? 'login';

switch ($pagina) {
    
    // REGISTRO PÚBLICO DE CLIENTES
    case 'registro_cliente':

        require_once __DIR__ .
            '/../app/Controllers/RegistroClienteController.php';

        (new RegistroClienteController())->registro();

        break;

    // CERRAR SESIÓN
    case 'logout':

        $auth = new AuthController();
        $auth->cerrarSesion();
        break;

    // INICIO DE SESIÓN
    
    // INICIO DE SESIÓN
    case 'login':

        $auth = new AuthController();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombreUsuario = trim($_POST['nombre_usuario'] ?? '');
            $clave = $_POST['clave'] ?? '';

            if ($auth->autenticar($nombreUsuario, $clave)) {

                $paneles = [1 => 'dashboard', 2 => 'panel_cuidador', 3 => 'panel_voley', 4 => 'panel_cliente'];
                $destino = $paneles[(int) $_SESSION['id_rol']] ?? 'logout';
                header('Location: index.php?pagina=' . $destino);
                exit;
            }

            $error = $auth->error;
        }

        require_once __DIR__ . '/../app/Views/auth/login.php';
        break;

        // PANEL DEL CLIENTE
case 'panel_cliente':
case 'panel_cuidador':
case 'panel_voley':
case 'mi_perfil':
case 'disponibilidad_cliente':
    require __DIR__ . '/paneles.php';
    break;

// FORMULARIO DE SOLICITUD DE RESERVA PARA CLIENTES
case 'solicitar_reserva':

    // Verificar que exista una sesión
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: index.php?pagina=login');
        exit;
    }

    // Verificar que sea cliente
    if ((int) $_SESSION['id_rol'] !== 4) {
        http_response_code(403);
        echo "Acceso denegado.";
        exit;
    }

    $controlador = new ReservaController();

    // Identificar automáticamente al cliente
    $clienteActual = $controlador->obtenerClientePorUsuario(
        (int) $_SESSION['id_usuario']
    );

    if (!$clienteActual) {
        http_response_code(403);
        echo "No existe un cliente activo asociado a esta cuenta.";
        exit;
    }

    // Consultar instalaciones reservables
    $instalaciones = $controlador->obtenerInstalaciones();

    require_once __DIR__ . '/../app/Views/reservas/solicitar.php';
    break;

    // CONSULTAR TARIFAS PARA CLIENTES
case 'obtener_tarifas_cliente':

    // Verificar sesión
    if (!isset($_SESSION['id_usuario'])) {
        http_response_code(401);
        exit;
    }

    // Permitir únicamente clientes
    if ((int) $_SESSION['id_rol'] !== 4) {
        http_response_code(403);
        exit;
    }

    $idInstalacion = filter_input(
        INPUT_GET,
        'id_instalacion',
        FILTER_VALIDATE_INT
    );

    header('Content-Type: application/json; charset=utf-8');

    if (!$idInstalacion || $idInstalacion < 1) {
        http_response_code(400);
        echo json_encode([]);
        exit;
    }

    $controlador = new ReservaController();
    $tarifas = $controlador->obtenerTarifas($idInstalacion);

    echo json_encode($tarifas);
    exit;

    // GUARDAR SOLICITUD DE RESERVA DEL CLIENTE
case 'guardar_solicitud_cliente':

    // Verificar que exista una sesión
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: index.php?pagina=login');
        exit;
    }

    // Permitir únicamente clientes
    if ((int) $_SESSION['id_rol'] !== 4) {
        http_response_code(403);
        echo "Acceso denegado.";
        exit;
    }

    // Aceptar únicamente solicitudes POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?pagina=panel_cliente');
        exit;
    }

    $controlador = new ReservaController();

    // Identificar automáticamente al cliente
    $clienteActual = $controlador->obtenerClientePorUsuario(
        (int) $_SESSION['id_usuario']
    );

    if (!$clienteActual) {
        http_response_code(403);
        echo "No existe un cliente activo asociado a esta cuenta.";
        exit;
    }

    // Recoger los datos del formulario
    $datos = [
        'id_instalacion' => (int) ($_POST['id_instalacion'] ?? 0),
        'id_tarifa' => (int) ($_POST['id_tarifa'] ?? 0),
        'fecha_reserva' => trim($_POST['fecha_reserva'] ?? ''),
        'hora_inicio' => trim($_POST['hora_inicio'] ?? ''),
        'hora_fin' => trim($_POST['hora_fin'] ?? ''),
        'observaciones' => trim($_POST['observaciones'] ?? '')
    ];

    try {

        $controlador->guardarSolicitudCliente(
            (int) $clienteActual['id_cliente'],
            $datos
        );

        $_SESSION['mensaje_reserva'] =
            'Tu solicitud de reservación fue enviada correctamente.';

        $_SESSION['tipo_mensaje_reserva'] = 'success';

    } catch (Exception $e) {

        $_SESSION['mensaje_reserva'] = $e->getMessage();
        $_SESSION['tipo_mensaje_reserva'] = 'danger';

    }

    header('Location: index.php?pagina=mis_reservas');
    exit;

    // CONSULTAR RESERVACIONES DEL CLIENTE
case 'mis_reservas':

    // Verificar que exista una sesión
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: index.php?pagina=login');
        exit;
    }

    // Permitir únicamente clientes
    if ((int) $_SESSION['id_rol'] !== 4) {
        http_response_code(403);
        echo "Acceso denegado.";
        exit;
    }

    $controlador = new ReservaController();

    // Identificar automáticamente al cliente
    $clienteActual = $controlador->obtenerClientePorUsuario(
        (int) $_SESSION['id_usuario']
    );

    if (!$clienteActual) {
        http_response_code(403);
        echo "No existe un cliente activo asociado a esta cuenta.";
        exit;
    }

    // Consultar únicamente sus reservaciones
    $reservas = $controlador->obtenerReservasPorCliente(
        (int) $clienteActual['id_cliente']
    );

    require_once __DIR__ . '/../app/Views/reservas/mis_reservas.php';
    break;


    // MODIFICAR UNA RESERVACIÓN DEL CLIENTE
    case 'modificar_reserva_cliente':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir únicamente clientes
        if ((int) $_SESSION['id_rol'] !== 4) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Aceptar únicamente POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=mis_reservas');
            exit;
        }

        $controlador = new ReservaController();

        // Obtener el cliente de la sesión
        $clienteActual = $controlador->obtenerClientePorUsuario(
            (int) $_SESSION['id_usuario']
        );

        if (!$clienteActual) {
            http_response_code(403);
            echo "No se encontró un cliente activo.";
            exit;
        }

        $idReserva = filter_input(
            INPUT_POST,
            'id_reserva',
            FILTER_VALIDATE_INT
        );

        $datos = [
            'id_instalacion' => (int) ($_POST['id_instalacion'] ?? 0),
            'id_tarifa' => (int) ($_POST['id_tarifa'] ?? 0),
            'fecha_reserva' => $_POST['fecha_reserva'] ?? '',
            'hora_inicio' => $_POST['hora_inicio'] ?? '',
            'hora_fin' => $_POST['hora_fin'] ?? '',
            'observaciones' => trim($_POST['observaciones'] ?? '')
        ];

        try {
            if (!$idReserva || $idReserva < 1) {
                throw new Exception('El número de reservación no es válido.');
            }

            $controlador->modificarReservaCliente(
                $idReserva,
                (int) $clienteActual['id_cliente'],
                $datos
            );

            $_SESSION['mensaje_reserva'] =
                'La modificación fue enviada y está pendiente de aprobación.';
            $_SESSION['tipo_mensaje_reserva'] = 'success';

        } catch (Throwable $e) {
            $_SESSION['mensaje_reserva'] = $e->getMessage();
            $_SESSION['tipo_mensaje_reserva'] = 'danger';
        }

        header('Location: index.php?pagina=mis_reservas');
        exit;

    // PANEL DEL ADMINISTRADOR
    case 'dashboard':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // El dashboard administrativo solo consulta datos globales para el rol 1.
        if ((int) $_SESSION['id_rol'] !== 1) {
            $paneles = [2 => 'panel_cuidador', 3 => 'panel_voley', 4 => 'panel_cliente'];
            $destino = $paneles[(int) $_SESSION['id_rol']] ?? 'logout';
            header('Location: index.php?pagina=' . $destino);
            exit;
        }

        // Consultar información del dashboard
        $errorDashboard = null;

        try {

            $controladorDashboard = new DashboardController();

            $estadisticas =
                $controladorDashboard->obtenerEstadisticas();

            $proximasReservas =
                $controladorDashboard->obtenerProximasReservas();

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $estadisticas = [
                'reservas_activas' => null,
                'total_usuarios' => null,
                'ingresos_mes' => null,
                'total_novedades' => null
            ];

            $proximasReservas = [];

            $errorDashboard =
                'No se pudo cargar la información del panel.';
        }

        require_once __DIR__ . '/../app/Views/dashboard/index.php';

        break;

    // CANCELAR UNA RESERVACIÓN DEL CLIENTE
    case 'cancelar_reserva_cliente':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir únicamente clientes
        if ((int) $_SESSION['id_rol'] !== 4) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Aceptar únicamente POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=mis_reservas');
            exit;
        }

        $controlador = new ReservaController();

        // Identificar al cliente mediante su sesión
        $clienteActual = $controlador->obtenerClientePorUsuario(
            (int) $_SESSION['id_usuario']
        );

        if (!$clienteActual) {
            http_response_code(403);
            echo "No existe un cliente activo asociado a esta cuenta.";
            exit;
        }

        $idReserva = filter_input(
            INPUT_POST,
            'id_reserva',
            FILTER_VALIDATE_INT
        );

        try {
            if (!$idReserva || $idReserva < 1) {
                throw new Exception('El número de reservación no es válido.');
            }

            $controlador->cancelarReservaCliente(
                $idReserva,
                (int) $clienteActual['id_cliente']
            );

            $_SESSION['mensaje_reserva'] =
                'La reservación fue cancelada correctamente.';

            $_SESSION['tipo_mensaje_reserva'] = 'success';

        } catch (Throwable $e) {

            $_SESSION['mensaje_reserva'] = $e->getMessage();
            $_SESSION['tipo_mensaje_reserva'] = 'danger';
        }

        header('Location: index.php?pagina=mis_reservas');
        exit;


    // MOSTRAR FORMULARIO PARA EDITAR UNA RESERVACIÓN
    case 'editar_reserva_cliente':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir únicamente clientes
        if ((int) $_SESSION['id_rol'] !== 4) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        $controlador = new ReservaController();

        // Identificar al cliente mediante su sesión
        $clienteActual = $controlador->obtenerClientePorUsuario(
            (int) $_SESSION['id_usuario']
        );

        if (!$clienteActual) {
            http_response_code(403);
            echo "No existe un cliente activo asociado a esta cuenta.";
            exit;
        }

        // Validar el ID de la reservación
        $idReserva = filter_input(
            INPUT_GET,
            'id_reserva',
            FILTER_VALIDATE_INT
        );

        if (!$idReserva || $idReserva < 1) {
            header('Location: index.php?pagina=mis_reservas');
            exit;
        }

        // Consultar la reservación
        $reservaEditar = $controlador->buscarPorId($idReserva);

        // Comprobar que pertenezca al cliente
        if (
            !$reservaEditar ||
            (int) $reservaEditar['id_cliente'] !== (int) $clienteActual['id_cliente']
        ) {
            http_response_code(403);
            echo "No puedes modificar esta reservación.";
            exit;
        }

        // Consultar instalaciones disponibles
        $instalaciones = $controlador->obtenerInstalaciones();

        // Consultar tarifas de la instalación actual
        $tarifas = $controlador->obtenerTarifas(
            (int) $reservaEditar['id_instalacion']
        );

        require_once __DIR__ . '/../app/Views/reservas/editar.php';
        break;


    // FORMULARIO PARA CREAR USUARIOS
    case 'crear_usuario':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Verificar rol de administrador
        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        $controladorClientes = new ClienteController();
$clientesDisponibles = $controladorClientes->obtenerSinCuenta();

                require_once __DIR__ . '/../app/Views/usuarios/crear.php';
        break;


    
    // GUARDAR NUEVO USUARIO
    case 'guardar_usuario':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Solo el administrador puede crear usuarios
        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Aceptar únicamente solicitudes POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=usuarios');
            exit;
        }

        // Recoger datos del formulario
        $datos = [
            'nombre_completo' => trim($_POST['nombre_completo'] ?? ''),
            'correo' => trim($_POST['correo'] ?? ''),
            'nombre_usuario' => trim($_POST['nombre_usuario'] ?? ''),
            'clave' => $_POST['clave'] ?? '',
            'id_rol' => (int) ($_POST['id_rol'] ?? 0)
        ];

        // Validar datos generales
        if (
            $datos['nombre_completo'] === '' ||
            !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL) ||
            $datos['nombre_usuario'] === '' ||
            strlen($datos['clave']) < 8 ||
            $datos['id_rol'] < 1 ||
            $datos['id_rol'] > 4
        ) {
            $_SESSION['mensaje_usuarios'] =
                'Verifique los datos. La contraseña debe tener al menos 8 caracteres.';
            $_SESSION['tipo_mensaje'] = 'danger';

            header('Location: index.php?pagina=crear_usuario');
            exit;
        }

        $controlador = new UsuarioController();

        try {

            if ($datos['id_rol'] === 4) {

                $idCliente = (int) ($_POST['id_cliente'] ?? 0);

                if ($idCliente < 1) {
                    throw new Exception(
                        'Debe seleccionar un cliente registrado.'
                    );
                }

                $controlador->crearCuentaCliente(
                    $datos,
                    $idCliente
                );

            } else {

                $controlador->guardar($datos);

            }

            $_SESSION['mensaje_usuarios'] =
                'Usuario registrado correctamente.';

            $_SESSION['tipo_mensaje'] = 'success';

            header('Location: index.php?pagina=usuarios');
            exit;

        } catch (Throwable $e) {

            $_SESSION['mensaje_usuarios'] = $e->getMessage();
            $_SESSION['tipo_mensaje'] = 'danger';

            header('Location: index.php?pagina=crear_usuario');
            exit;
        }

        
$datos = [
    'nombre_completo' => trim($_POST['nombre_completo'] ?? ''),
    'correo' => trim($_POST['correo'] ?? ''),
    'nombre_usuario' => trim($_POST['nombre_usuario'] ?? ''),
    'clave' => $_POST['clave'] ?? '',
    'id_rol' => (int) ($_POST['id_rol'] ?? 0)
];

$controlador = new UsuarioController();

try {

    if ($datos['id_rol'] === 4) {

        $idCliente = (int) ($_POST['id_cliente'] ?? 0);

        if ($idCliente < 1) {
            throw new Exception('Debe seleccionar un cliente registrado.');
        }

        $controlador->crearCuentaCliente($datos, $idCliente);

    } else {

        $controlador->guardar($datos);

    }

    $_SESSION['mensaje_usuarios'] = 'Usuario registrado correctamente.';
    $_SESSION['tipo_mensaje'] = 'success';

} catch (Throwable $e) {

    $_SESSION['mensaje_usuarios'] = $e->getMessage();
    $_SESSION['tipo_mensaje'] = 'danger';

}

header('Location: index.php?pagina=usuarios');
exit;


    // FORMULARIO PARA EDITAR USUARIOS
    case 'editar_usuario':

        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            header('Location: index.php?pagina=usuarios');
            exit;
        }

        $controlador = new UsuarioController();
        $usuario = $controlador->buscarPorId($id);

        if (!$usuario) {
            header('Location: index.php?pagina=usuarios');
            exit;
        }

        require_once __DIR__ . '/../app/Views/usuarios/editar.php';
        break;


    // ACTUALIZAR USUARIO
    case 'actualizar_usuario':

        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=usuarios');
            exit;
        }

        $datos = [
            'id_usuario' => (int) ($_POST['id_usuario'] ?? 0),
            'nombre_completo' => trim($_POST['nombre_completo'] ?? ''),
            'correo' => trim($_POST['correo'] ?? ''),
            'nombre_usuario' => trim($_POST['nombre_usuario'] ?? ''),
            'id_rol' => (int) ($_POST['id_rol'] ?? 0)
        ];

        if (
            $datos['id_usuario'] < 1 ||
            $datos['nombre_completo'] === '' ||
            !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL) ||
            $datos['nombre_usuario'] === '' ||
            $datos['id_rol'] < 1 ||
            $datos['id_rol'] > 4
        ) {
            header('Location: index.php?pagina=usuarios');
            exit;
        }

        $controlador = new UsuarioController();
        $controlador->actualizar($datos);

        header('Location: index.php?pagina=usuarios');
        exit;

            // CAMBIAR ESTADO DE UN USUARIO
    case 'cambiar_estado_usuario':

        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=usuarios');
            exit;
        }

        $id = filter_input(
            INPUT_POST,
            'id_usuario',
            FILTER_VALIDATE_INT
        );

        $estado = $_POST['estado'] ?? '';

        $estadosPermitidos = ['Activo', 'Inactivo', 'Bloqueado'];

        if (
            !$id ||
            $id < 1 ||
            !in_array($estado, $estadosPermitidos, true)
        ) {
            header('Location: index.php?pagina=usuarios');
            exit;
        }

        // Evitar que el administrador desactive o bloquee su propia cuenta
        if ($id === (int) $_SESSION['id_usuario'] && $estado !== 'Activo') {
            header('Location: index.php?pagina=usuarios');
            exit;
        }

        $controlador = new UsuarioController();
        $controlador->cambiarEstado($id, $estado);

        header('Location: index.php?pagina=usuarios');
        exit;

    // GESTIÓN DE USUARIOS
    case 'usuarios':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Verificar que sea administrador
        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Consultar usuarios
        $controlador = new UsuarioController();
        $usuarios = $controlador->listar();

        // Mostrar la vista
        require_once __DIR__ . '/../app/Views/usuarios/index.php';
        break;

            // GESTIÓN DE INSTALACIONES
    case 'instalaciones':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Verificar que sea administrador
        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Consultar instalaciones
        $controlador = new InstalacionController();
        $instalaciones = $controlador->listar();

        // Mostrar la vista
        require_once __DIR__ . '/../app/Views/instalaciones/index.php';
        break;

    // GESTIÓN DE RESERVACIONES
    case 'reservas':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Verificar que sea administrador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2, 3], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Consultar reservaciones
        $esConsultaVoley = (int) $_SESSION['id_rol'] === 3;
        if ($esConsultaVoley) {
            require_once __DIR__ . '/../app/Controllers/PanelRolController.php';
            $reservas = (new PanelRolController())->listarReservasVoley();
        } else {
            $controlador = new ReservaController();
            $reservas = $controlador->listar();
        }

        // Mostrar la vista
        require_once __DIR__ . '/../app/Views/reservas/index.php';
        break;

    // GESTIÓN DE CLIENTES
    case 'clientes':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir acceso al administrador y cuidador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Consultar clientes
        $controlador = new ClienteController();
        $clientes = $controlador->listar();

        // Mostrar la vista
        require_once __DIR__ . '/../app/Views/clientes/index.php';
        break;

            // GESTIÓN DE PAGOS
    case 'pagos':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir administrador, cuidador y presidente
        if (!in_array((int) $_SESSION['id_rol'], [1, 2, 3], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Consultar reservaciones pendientes según el rol del usuario
$controlador = new PagoController();

$reservas = $controlador->listarReservasPendientesPago(
    (int) $_SESSION['id_rol']
);

        // Mostrar el listado de pagos
        require_once __DIR__ . '/../app/Views/pagos/index.php';
        break;


    // REGISTRAR PAGO EN EFECTIVO
    case 'registrar_pago':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir administrador, cuidador y presidente
        if (!in_array((int) $_SESSION['id_rol'], [1, 2, 3], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Aceptar únicamente solicitudes POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=pagos');
            exit;
        }

        // Validar el ID de la reservación
        $idReserva = filter_input(
            INPUT_POST,
            'id_reserva',
            FILTER_VALIDATE_INT
        );

        try {

            if (!$idReserva || $idReserva < 1) {
                throw new Exception('La reservación no es válida.');
            }

            $controlador = new PagoController();

            $resultado = $controlador->registrarPago(
                $idReserva,
                (int) $_SESSION['id_usuario'],
                (int) $_SESSION['id_rol']
            );

            $_SESSION['mensaje_pago'] =
                'Pago registrado correctamente. Recibo: ' .
                $resultado['numero_recibo'];

            $_SESSION['tipo_mensaje_pago'] = 'success';

        } catch (Throwable $e) {

            $_SESSION['mensaje_pago'] = $e->getMessage();
            $_SESSION['tipo_mensaje_pago'] = 'danger';
        }

        header('Location: index.php?pagina=pagos');
        exit;



    // FORMULARIO PARA CREAR CLIENTES
    case 'crear_cliente':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir administrador y cuidador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        require_once __DIR__ . '/../app/Views/clientes/crear.php';
        break;


    // GUARDAR NUEVO CLIENTE
    case 'guardar_cliente':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir administrador y cuidador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Aceptar únicamente solicitudes POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=clientes');
            exit;
        }

        // Recoger los datos del formulario
        $datos = [
            'cedula' => trim($_POST['cedula'] ?? ''),
            'nombres' => trim($_POST['nombres'] ?? ''),
            'apellidos' => trim($_POST['apellidos'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'correo' => trim($_POST['correo'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'id_usuario' => null
        ];

        // Registrar cliente
        $controlador = new ClienteController();
        $resultado = $controlador->guardar($datos);

        // Guardar mensaje para mostrarlo en el listado
        $_SESSION['mensaje_clientes'] = $resultado['mensaje'];
        $_SESSION['tipo_mensaje'] = $resultado['exito']
            ? 'success'
            : 'danger';

        header('Location: index.php?pagina=clientes');
        exit;
        

    // FORMULARIO PARA EDITAR CLIENTES
    case 'editar_cliente':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir administrador y cuidador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Obtener ID del cliente
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            header('Location: index.php?pagina=clientes');
            exit;
        }

        // Buscar cliente
        $controlador = new ClienteController();
        $cliente = $controlador->buscarPorId($id);

        if (!$cliente) {
            header('Location: index.php?pagina=clientes');
            exit;
        }

        // Mostrar formulario
        require_once __DIR__ . '/../app/Views/clientes/editar.php';
        break;


    // ACTUALIZAR CLIENTES
    case 'actualizar_cliente':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir administrador y cuidador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Aceptar únicamente solicitudes POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=clientes');
            exit;
        }

        // Recoger datos del formulario
        $id = (int) ($_POST['id_cliente'] ?? 0);

        $datos = [
            'cedula' => trim($_POST['cedula'] ?? ''),
            'nombres' => trim($_POST['nombres'] ?? ''),
            'apellidos' => trim($_POST['apellidos'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'correo' => trim($_POST['correo'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? '')
        ];

        // Actualizar cliente
        $controlador = new ClienteController();
        $resultado = $controlador->actualizar($id, $datos);

        // Guardar mensaje
        $_SESSION['mensaje_clientes'] = $resultado['mensaje'];
        $_SESSION['tipo_mensaje'] = $resultado['exito']
            ? 'success'
            : 'danger';

        header('Location: index.php?pagina=clientes');
        exit;


            // FORMULARIO PARA CREAR UNA RESERVACIÓN
    case 'crear_reserva':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Verificar que sea administrador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
    http_response_code(403);
    echo "Acceso denegado.";
    exit;
        }
        // Consultar clientes e instalaciones
        $controlador = new ReservaController();

        $clientes = $controlador->obtenerClientes();
        $instalaciones = $controlador->obtenerInstalaciones();

        // Mostrar formulario
        require_once __DIR__ . '/../app/Views/reservas/crear.php';
        break;


    // GUARDAR UNA NUEVA RESERVACIÓN
     case 'guardar_reserva':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Verificar que sea administrador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
    http_response_code(403);
    echo "Acceso denegado.";
    exit;
}

        // Aceptar únicamente solicitudes POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=reservas');
            exit;
        }

        // Recoger los datos del formulario
        $datos = [
            'id_cliente' => (int) ($_POST['id_cliente'] ?? 0),
            'id_instalacion' => (int) ($_POST['id_instalacion'] ?? 0),
            'id_tarifa' => (int) ($_POST['id_tarifa'] ?? 0),
            'fecha_reserva' => $_POST['fecha_reserva'] ?? '',
            'hora_inicio' => $_POST['hora_inicio'] ?? '',
            'hora_fin' => $_POST['hora_fin'] ?? '',
            'observaciones' => trim($_POST['observaciones'] ?? '')
        ];

        // Guardar la reservación
        $controlador = new ReservaController();
        try {
            if (!$controlador->guardar($datos)) {
                throw new RuntimeException('No se pudo registrar la reservación.');
            }
            $_SESSION['mensaje_reserva'] = 'Reservación registrada correctamente.';
            $_SESSION['tipo_mensaje_reserva'] = 'success';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $_SESSION['mensaje_reserva'] = 'No se pudo registrar la reservación. Verifica los datos.';
            $_SESSION['tipo_mensaje_reserva'] = 'danger';
        }

        header('Location: index.php?pagina=reservas');
        exit;


    // CONFIRMAR O RECHAZAR UNA SOLICITUD DE RESERVA
    case 'cambiar_estado_reserva':

        // Verificar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Permitir únicamente administrador y cuidador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Aceptar únicamente solicitudes POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?pagina=reservas');
            exit;
        }

        // Recoger y validar los datos
        $idReserva = filter_input(
            INPUT_POST,
            'id_reserva',
            FILTER_VALIDATE_INT
        );

        $nuevoEstado = $_POST['nuevo_estado'] ?? '';

        if (!$idReserva || $idReserva < 1 ||
            !in_array($nuevoEstado, ['Confirmada', 'Rechazada'], true)) {
            $_SESSION['mensaje_reserva'] = 'Los datos enviados no son válidos.';
            $_SESSION['tipo_mensaje_reserva'] = 'danger';
            header('Location: index.php?pagina=reservas');
            exit;
        }

        // Cambiar el estado de la reserva
        try {
            $controlador = new ReservaController();
            $controlador->cambiarEstado($idReserva, $nuevoEstado);

            $_SESSION['mensaje_reserva'] =
                'La solicitud fue procesada correctamente.';
            $_SESSION['tipo_mensaje_reserva'] = 'success';
        } catch (Throwable $e) {
            $_SESSION['mensaje_reserva'] = $e->getMessage();
            $_SESSION['tipo_mensaje_reserva'] = 'danger';
        }

        header('Location: index.php?pagina=reservas');
        exit;


    // CONSULTAR TARIFAS SEGÚN LA INSTALACIÓN
    case 'obtener_tarifas':

        // Verificar sesión
        if (!isset($_SESSION['id_usuario'])) {
            http_response_code(401);
            exit;
        }

        // Permitir administrador y cuidador
        if (!in_array((int) $_SESSION['id_rol'], [1, 2], true)) {
            http_response_code(403);
            exit;
        }

        // Obtener el ID de la instalación
        $idInstalacion = filter_input(
            INPUT_GET,
            'id_instalacion',
            FILTER_VALIDATE_INT
        );

        if (!$idInstalacion || $idInstalacion < 1) {
            http_response_code(400);
            echo json_encode([]);
            exit;
        }

        // Consultar tarifas
        $controlador = new ReservaController();
        $tarifas = $controlador->obtenerTarifas($idInstalacion);

        // Devolver resultados en formato JSON
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($tarifas);
        exit;

        // GESTIÓN FINANCIERA
        case 'finanzas':
        case 'guardar_movimiento':
        case 'resolver_movimiento':

            require __DIR__ . '/finanzas.php';
            break;

        // GESTIÓN DE EVENTOS DEPORTIVOS
        case 'eventos':
        case 'guardar_evento':
        case 'actualizar_evento':
        case 'cambiar_estado_evento':

            require __DIR__ . '/eventos.php';
            break;

            // REGISTRO DE NOVEDADES
        case 'novedades':
        case 'guardar_novedad':
        case 'seguimiento_novedad':
        case 'foto_novedad':

            require __DIR__ . '/novedades.php';
            break;

            // GESTIÓN DE INFORMES MENSUALES
        case 'informes':
        case 'crear_informe':
        case 'guardar_informe':
        case 'aprobar_informe':
        case 'adjuntar_informe':
        case 'imprimir_informe':
        case 'descargar_anexo_informe':

            require __DIR__ . '/informes.php';
            break;

    default:
        echo "Página no encontrada.";
        break;
}
