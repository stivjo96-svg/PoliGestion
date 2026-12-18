<?php
// Este archivo se incluye desde el switch de routes/web.php.
if (empty($_SESSION['id_usuario'])) {
    header('Location: index.php?pagina=login');
    exit;
}
if ((int)($_SESSION['id_rol'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Acceso denegado.');
}
require_once __DIR__ . '/../app/Controllers/FinanzaController.php';
if (empty($_SESSION['csrf_finanzas'])) {
    $_SESSION['csrf_finanzas'] = bin2hex(random_bytes(32));
}
if ($pagina === 'finanzas') {
    $controlador = new FinanzaController();
    $movimientos = $controlador->listar();
    require __DIR__ . '/../app/Views/finanzas/index.php';
    return;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
$token = $_POST['csrf_finanzas'] ?? '';
if (!is_string($token) || !hash_equals($_SESSION['csrf_finanzas'], $token)) {
    http_response_code(403);
    exit('Solicitud no válida. Regresa al módulo de finanzas e inténtalo nuevamente.');
}
try {
    $controlador = new FinanzaController();
    $idUsuario = (int)$_SESSION['id_usuario'];
    if ($pagina === 'guardar_movimiento') {
        $controlador->guardar($_POST, $idUsuario);
        $mensaje = 'Movimiento registrado. Está pendiente de aprobación.';
    } elseif ($pagina === 'resolver_movimiento') {
        $controlador->resolver($_POST, $idUsuario);
        $mensaje = 'Estado del movimiento actualizado correctamente.';
    } else {
        http_response_code(404);
        exit('Ruta no encontrada.');
    }
    // Renovar el token después de una operación exitosa para evitar reenvíos.
    unset($_SESSION['csrf_finanzas']);
    $_SESSION['mensaje_finanzas'] = $mensaje;
    $_SESSION['tipo_finanzas'] = 'success';
} catch (DomainException $e) {
    $_SESSION['mensaje_finanzas'] = $e->getMessage();
    $_SESSION['tipo_finanzas'] = 'danger';
} catch (Throwable $e) {
    error_log('PoliGestión - finanzas: ' . $e->getMessage());
    $_SESSION['mensaje_finanzas'] = 'No se pudo guardar la operación. Revisa el registro e inténtalo nuevamente.';
    $_SESSION['tipo_finanzas'] = 'danger';
}
header('Location: index.php?pagina=finanzas');
exit;
