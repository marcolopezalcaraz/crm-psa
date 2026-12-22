<?php

require_once dirname(__DIR__, 3).'/includes/db.php';
require_once dirname(__DIR__, 3).'/includes/rbac_config.php';
require_once dirname(__DIR__, 3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 3).'/includes/contratos_module.php';

$auth = new AuthMiddleware();
$auth->requirePermission('contratos_asignaciones.view');
$user_id = $auth->getUserId();
$user_name = $auth->getUserName();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$repo = contratos_ejecucion_repository($pdo);
$ejecucion = $repo->buscar($id);

if (!$ejecucion) {
    header('Location: '.ContratoRoutes::asignaciones(['error' => 'Ejecución no encontrada.']));
    exit;
}

$puede_gestionar_ejecucion = contratos_asignaciones_puede_gestionar_contrato($pdo, $user_id, $user_name, (int)$ejecucion['contrato_id'])
    && $auth->hasPermission('contratos_asignaciones.edit');
$tiene_permiso_base_crear = $auth->hasPermission('contratos_asignaciones.create');
$puede_crear_tareas = ContratoTaskPolicy::puedeCrearTarea($pdo, (int)$user_id, (string)$user_name, $id, $tiene_permiso_base_crear);
$vista_solo_tareas = !$puede_gestionar_ejecucion && ContratoTaskPolicy::esDelegadorOperativo($pdo, (int)$user_id, $id);
if (!ContratoTaskPolicy::puedeVerEjecucion($pdo, (int)$user_id, (string)$user_name, $id)) {
    header('Location: '.ContratoRoutes::misAsignaciones(['error' => 'No tiene acceso a esta ejecución.']));
    exit;
}
$error = '';
$mensaje = [
    'creada' => 'Ejecución creada correctamente.',
    'actualizada' => 'Ejecución actualizada correctamente.',
    'asignacion_creada' => 'Usuario habilitado correctamente.',
    'tarea_creada' => 'Tarea contractual creada correctamente.',
    'tarea_actualizada' => 'Tarea contractual actualizada correctamente.',
][$_GET['mensaje'] ?? ''] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!$puede_gestionar_ejecucion) {
            throw new InvalidArgumentException('No tiene permiso para modificar esta ejecución.');
        }
        contratos_ejecucion_service($pdo)->actualizar($id, $_POST, $user_id, $user_name);
        header('Location: '.ContratoRoutes::ejecucion($id, ['mensaje' => 'actualizada']));
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $error = 'No se pudo actualizar la ejecución.';
    }
}

$ejecucion = $repo->buscar($id);
$asignaciones = $vista_solo_tareas ? [] : $repo->participantes($id);
$tareas = $repo->tareas($id);
foreach($tareas as&$tarea){$tarea['resumen_estimacion']=contratos_asignaciones_resumen_estimacion_tarea($tarea['horas_estimadas']!==null?(float)$tarea['horas_estimadas']:null,(float)($tarea['horas_reales']??0),(string)$tarea['estado']);}unset($tarea);
$registros = $vista_solo_tareas ? [] : $repo->registros($id);
$usuarios_contrato = $vista_solo_tareas ? [] : contratos_asignaciones_usuarios_permitidos_contrato($pdo, (int)$ejecucion['contrato_id']);
$participantes_ids = $vista_solo_tareas ? [] : $repo->participantesIds($id);
$puede_editar_tarea = static function (array $tarea) use ($pdo, $user_id, $user_name, $auth, $ejecucion): bool {
    return ContratoTaskPolicy::puedeEditarTarea(
        $pdo,
        (int)$user_id,
        (string)$user_name,
        $tarea + ['ejecucion_estado' => $ejecucion['estado'] ?? ''],
        $auth->hasPermission('contratos_asignaciones.edit')
    );
};
$page_title = 'Ejecución operativa';
require dirname(__DIR__, 3).'/views/contratos/ejecucion_ver.php';
