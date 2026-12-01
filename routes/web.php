<?php

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/UsuarioController.php';
require_once __DIR__ . '/../app/Controllers/InstalacionController.php';
require_once __DIR__ . '/../app/Controllers/ReservaController.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pagina = $_GET['pagina'] ?? 'login';

switch ($pagina) {

    // INICIO DE SESIÓN
    case 'login':

        $auth = new AuthController();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombreUsuario = trim($_POST['nombre_usuario'] ?? '');
            $clave = $_POST['clave'] ?? '';

            if ($auth->autenticar($nombreUsuario, $clave)) {
                header('Location: index.php?pagina=dashboard');
                exit;
            }

            $error = $auth->error;
        }

        require_once __DIR__ . '/../app/Views/auth/login.php';
        break;


    // PANEL DEL ADMINISTRADOR
    case 'dashboard':

        // Comprobar que exista una sesión
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?pagina=login');
            exit;
        }

        // Comprobar que el usuario tenga el rol de administrador
        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado. No tienes permisos de administrador.";
            exit;
        }

        require_once __DIR__ . '/../app/Views/dashboard/index.php';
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

                require_once __DIR__ . '/../app/Views/usuarios/crear.php';
        break;


    // GUARDAR NUEVO USUARIO
    case 'guardar_usuario':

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
            'nombre_completo' => trim($_POST['nombre_completo'] ?? ''),
            'correo' => trim($_POST['correo'] ?? ''),
            'nombre_usuario' => trim($_POST['nombre_usuario'] ?? ''),
            'clave' => $_POST['clave'] ?? '',
            'id_rol' => (int) ($_POST['id_rol'] ?? 0)
        ];

        $controlador = new UsuarioController();
        $controlador->guardar($datos);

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
        if ((int) $_SESSION['id_rol'] !== 1) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        // Consultar reservaciones
        $controlador = new ReservaController();
        $reservas = $controlador->listar();

        // Mostrar la vista
        require_once __DIR__ . '/../app/Views/reservas/index.php';
        break;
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
        $controlador->guardar($datos);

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


    default:
        echo "Página no encontrada.";
        break;
}
