<?php

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/UsuarioController.php';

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
        
    default:
        echo "Página no encontrada.";
        break;
}
