<?php
// Este archivo se ejecuta desde web.php; no emite HTML antes de comprobar acceso.
if (!isset($_SESSION['id_usuario'])) { header('Location: index.php?pagina=login'); exit; }
$rolPanel = (int) ($_SESSION['id_rol'] ?? 0);
$permisosPanel = ['panel_cuidador'=>2,'panel_voley'=>3,'panel_cliente'=>4,'mi_perfil'=>4,'disponibilidad_cliente'=>4];
if (($permisosPanel[$pagina] ?? 0) !== $rolPanel || $rolPanel === 0) { http_response_code(403); echo 'Acceso denegado.'; exit; }
require_once __DIR__ . '/../app/Controllers/PanelRolController.php';
if ($rolPanel === 2 || $rolPanel === 3) {
    $errorPanel = null; $resumen = ['conteos'=>[],'proximas'=>[]]; $porCobrar = null;
    try {
        $resumen = (new PanelRolController())->resumenPersonal($rolPanel);
        $porCobrar = count((new PagoController())->listarReservasPendientesPago($rolPanel));
    } catch (Throwable $e) { error_log($e->getMessage()); $errorPanel = 'No se pudo consultar toda la información del panel.'; }
    require __DIR__ . '/../app/Views/dashboard/personal.php';
} else {
    $controlador = new ReservaController();
    $clienteActual = $controlador->obtenerClientePorUsuario((int)$_SESSION['id_usuario']);
    if (!$clienteActual) { http_response_code(403); echo 'No existe un cliente activo asociado a esta cuenta.'; exit; }
    if ($pagina === 'panel_cliente') {
        $reservas = $controlador->obtenerReservasPorCliente((int)$clienteActual['id_cliente']);
        require __DIR__ . '/../app/Views/clientes/panel.php';
    } elseif ($pagina === 'mi_perfil') {
        // Recuperar solo los datos personales de la cuenta autenticada.
        $detalleCliente = (new ClienteController())->buscarPorUsuario((int)$_SESSION['id_usuario']);
        if (is_array($detalleCliente) && (int)($detalleCliente['id_cliente'] ?? 0) === (int)$clienteActual['id_cliente']) { $clienteActual = array_merge($clienteActual,$detalleCliente); }
        require __DIR__ . '/../app/Views/clientes/perfil.php';
    } else {
        $instalaciones = (new InstalacionController())->listar();
        $hoy = (new DateTimeImmutable('now',new DateTimeZone('America/Guayaquil')))->format('Y-m-d');
        $fecha = is_string($_GET['fecha'] ?? null) ? $_GET['fecha'] : $hoy;
        $d = DateTimeImmutable::createFromFormat('!Y-m-d',$fecha);
        if (!$d || $d->format('Y-m-d') !== $fecha || $fecha < $hoy) { $fecha = $hoy; }
        $idSeleccionado = (int)filter_input(INPUT_GET,'id_instalacion',FILTER_VALIDATE_INT);
        $seleccion = null; $ocupados = [];
        foreach ($instalaciones as $item) { if ((int)$item['id_instalacion'] === $idSeleccionado && (int)$item['es_reservable'] === 1 && $item['estado'] === 'Disponible') { $seleccion=$item; break; } }
        if ($seleccion) { $ocupados = (new PanelRolController())->horariosOcupados($idSeleccionado,$fecha); }
        require __DIR__ . '/../app/Views/clientes/disponibilidad.php';
    }
}
