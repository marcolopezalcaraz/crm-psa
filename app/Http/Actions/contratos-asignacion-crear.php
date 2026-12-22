<?php

require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/contratos_module.php';
require_once 'includes/contratos_asignaciones_notificaciones_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('contratos_asignaciones.view');
$user_id = (int) $auth->getUserId();
$user_name = (string) $auth->getUserName();
$user_role = $auth->getUserRole();
$mensaje_error = '';
$modal = !empty($_GET['modal']) || !empty($_POST['modal']);
if($modal){header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');header('Pragma: no-cache');}

$ejecucion_id_form = (int) ($_POST['ejecucion_id'] ?? $_GET['ejecucion_id'] ?? 0);
$ejecucionRepo = contratos_ejecucion_repository($pdo);
$ejecucion = $ejecucion_id_form ? $ejecucionRepo->buscar($ejecucion_id_form) : null;
if (!$ejecucion || ContratoEjecucionConfig::cerrada($ejecucion['estado'])) {
    header('Location: ' . ContratoRoutes::asignaciones(['error' => 'Primero seleccione o cree una ejecución activa.']));
    exit;
}
$contrato_preseleccionado = (int) $ejecucion['contrato_id'];
$tiene_permiso_base_crear = $auth->hasPermission('contratos_asignaciones.create');
$puede_crear_tarea = ContratoTaskPolicy::puedeCrearTarea($pdo, $user_id, $user_name, $ejecucion_id_form, $tiene_permiso_base_crear);
if (!$puede_crear_tarea) {
    header('Location: ' . ContratoRoutes::asignaciones(['error' => 'No tiene permiso para planificar tareas en ese contrato.']));
    exit;
}

$usuarios_contrato = ContratoTaskPolicy::usuariosAsignables($pdo, $user_id, $user_name, $ejecucion_id_form, $tiene_permiso_base_crear);
$catalogo_tareas = contratos_tareas_catalogo_repository($pdo)->listar(true);
$csrf_token = generateCSRFToken();
$idempotency_key = trim((string) ($_POST['idempotency_key'] ?? ''));
if (!preg_match('/^[a-f0-9]{64}$/', $idempotency_key)) $idempotency_key = bin2hex(random_bytes(32));
$_POST['idempotency_key'] = $idempotency_key;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) throw new InvalidArgumentException('La sesión del formulario expiró. Recargue la página.');
        $asignacionService = contratos_asignacion_service($pdo);
        $asignacion_id = $asignacionService->crear($_POST, $user_id, $user_name, $tiene_permiso_base_crear);
        if ($asignacionService->ultimaCreacionFueNueva()) contratos_asignaciones_notificar_usuario_nueva($pdo, $asignacion_id);
        if ($modal) {
            header('Content-Type: text/html; charset=utf-8');
            echo '<!doctype html><html><body><script>window.parent.postMessage({tipo:"contrato-tarea-guardada",codigo:"tarea_creada"},window.location.origin);</script></body></html>';
            exit;
        }
        header('Location: ' . ContratoRoutes::ejecucion($ejecucion_id_form, ['mensaje' => 'tarea_creada']));
        exit;
    } catch (InvalidArgumentException $e) {
        $mensaje_error = $e->getMessage();
    } catch (Throwable $e) {
        error_log('Error creando tarea contractual: ' . $e->getMessage());
        $mensaje_error = 'No se pudo crear la tarea contractual.';
    }
}

$page_title = 'Nueva tarea contractual';
require dirname(__DIR__, 3) . '/views/contratos/asignacion_crear.php';
