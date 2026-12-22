<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.view');

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$tarea_id = (int) ($_GET['id'] ?? 0);

$tarea = $tarea_id > 0 ? pm_obtener_tarea($pdo, $tarea_id) : null;
if (!$tarea) {
    header('Location: '.ProyectoRoutes::index(['error'=>'Tarea no encontrada.']));
    exit;
}

$proyecto_id = (int) $tarea['proyecto_id'];
$puede = $auth->hasPermission('pm.tareas.manage')
    || pm_puede_editar_proyecto($pdo, $user_id, $user_role, $proyecto_id);

if (!$puede) {
    header('Location: '.ProyectoRoutes::ver(['id'=>$proyecto_id,'error'=>'No puede eliminar tareas.']));
    exit;
}

$pdo->prepare('DELETE FROM pm_tareas WHERE id = ? AND proyecto_id = ?')->execute([$tarea_id, $proyecto_id]);
header('Location: '.ProyectoRoutes::ver(['id'=>$proyecto_id,'mensaje'=>'tarea_eliminada']));
exit;
