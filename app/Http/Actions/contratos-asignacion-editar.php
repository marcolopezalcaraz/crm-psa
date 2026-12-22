<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/contratos_module.php';
require_once 'includes/contratos_asignaciones_notificaciones_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('contratos_asignaciones.view');

$user_id = $auth->getUserId();
$user_name = $auth->getUserName();
$modal = !empty($_GET['modal']) || !empty($_POST['modal']);
if($modal){header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');header('Pragma: no-cache');}

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: '.ContratoRoutes::asignaciones(['error'=>'ID inválido']));
    exit;
}

$asignacion = contratos_asignaciones_obtener($pdo, $id);
if (!$asignacion) {
    header('Location: '.ContratoRoutes::asignaciones(['error'=>'Asignación no encontrada']));
    exit;
}
if (($asignacion['tipo'] ?? 'tarea') !== 'tarea') {
    header('Location: '.ContratoRoutes::asignacion($id, ['error'=>'Los participantes y sus cargas son de solo lectura. Modifique los participantes desde la ejecución.']));
    exit;
}
$tiene_permiso_base_editar = $auth->hasPermission('contratos_asignaciones.edit');
if (!ContratoTaskPolicy::puedeEditarTarea($pdo, (int)$user_id, (string)$user_name, $asignacion, $tiene_permiso_base_editar)) {
    header('Location: '.ContratoRoutes::asignacion($id, ['error'=>'No tiene permiso para editar esta tarea.']));
    exit;
}

$mensaje_error = '';
$ejecucionRepo = contratos_ejecucion_repository($pdo);
$usuarios = ContratoTaskPolicy::usuariosAsignables($pdo, (int)$user_id, (string)$user_name, (int)$asignacion['ejecucion_id'], $tiene_permiso_base_editar);
$responsables_ids = (new ContratoAsignacionRepository($pdo))->responsablesIds($id);
$catalogo_tareas = contratos_tareas_catalogo_repository($pdo)->listar(false);
$csrf_token = generateCSRFToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            throw new InvalidArgumentException('La sesión del formulario expiró. Recargue la página.');
        }
        $cambio=contratos_asignacion_service($pdo)->actualizar($id,$_POST,(int)$user_id,(string)$user_name,$tiene_permiso_base_editar);
        contratos_asignaciones_notificar_usuario_cambio_estado($pdo,$id,$cambio['estado_anterior'],$cambio['estado_nuevo']);
        if($modal){header('Content-Type: text/html; charset=utf-8');echo '<!doctype html><html><body><script>window.parent.postMessage({tipo:"contrato-tarea-guardada",codigo:"tarea_actualizada"},window.location.origin);</script></body></html>';exit;}
        header('Location: '.ContratoRoutes::asignacion($id,['mensaje'=>'asignacion_actualizada']));exit;
    } catch (InvalidArgumentException $e) {
        $mensaje_error=$e->getMessage();
    } catch (Throwable $e) {
        error_log('Error actualizando asignación: '.$e->getMessage());
        $mensaje_error='No se pudo actualizar la asignación.';
    }
} else {
    $_POST=$asignacion;
    $_POST['responsables_ids'] = $responsables_ids;
}

$horas_registradas_asignacion = contratos_asignaciones_horas_registradas_asignacion($pdo, $id);

$page_title = 'Editar Asignación por Contrato';
require dirname(__DIR__, 3).'/views/contratos/asignacion_editar.php';
