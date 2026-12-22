<?php
require "includes/AuthMiddleware.php";
require_once 'includes/rbac_config.php';
require "includes/db.php";
require_once 'includes/crm_flujo_helper.php';
require_once 'includes/prospectos_module.php';
require_once 'app/Auth/AuthRoutes.php';

// Inicializar autenticación (mismo permiso que en includes/rbac_config.php para esta página)
$auth = new AuthMiddleware();

if (!$auth->hasAnyPermission(['prospectos.delete'])) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

$user_rol = $auth->getUserRole();
$user_id = (int)$auth->getUserId();
$crm_responsible_scope=CrmVisibility::responsibleScope($auth);

$mensaje_error = '';
$mensaje_exito = '';

$prospecto_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$prospecto_id) {
    header('Location: '.ProspectoRoutes::dashboard());
    exit;
}

$prospectosController = prospectos_controller($pdo);
$datosEliminacion = $prospectosController->datosEliminacion((int) $prospecto_id,$crm_responsible_scope);
if ($datosEliminacion === null) {
    header('Location: '.ProspectoRoutes::dashboard());
    exit;
}
$prospecto = $datosEliminacion['prospecto'];
$oportunidades_count = $datosEliminacion['oportunidades_count'];
$tiene_oportunidades = $datosEliminacion['tiene_oportunidades'];
$esta_convertido = $datosEliminacion['esta_convertido'];

// Procesar eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_eliminacion'])) {
    $mensaje_error = $prospectosController->procesarEliminacion(
        (int) $prospecto_id,
        (string) ($_POST['confirmacion'] ?? '')
    );
}

// Mostrar mensaje de éxito si viene por GET
if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'prospecto_eliminado') {
    $mensaje_exito = 'Prospecto eliminado exitosamente.';
}
require dirname(__DIR__,3) . '/views/prospectos/eliminar.php';
