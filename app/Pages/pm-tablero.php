<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.view');

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$puede_manage_tareas = $auth->hasPermission('pm.tareas.manage');
$proyecto_id = (int) ($_GET['proyecto_id'] ?? 0);

if ($proyecto_id <= 0 || !pm_puede_ver_proyecto($pdo, $user_id, $user_role, $proyecto_id)) {
    header('Location: '.ProyectoRoutes::index(['error'=>'Proyecto no encontrado.']));
    exit;
}

$proyecto = pm_obtener_proyecto($pdo, $proyecto_id);
$columnas = [
    'pendiente' => ['label' => 'Pendiente', 'class' => 'secondary'],
    'en_progreso' => ['label' => 'En progreso', 'class' => 'primary'],
    'completada' => ['label' => 'Completada', 'class' => 'success'],
];
$tareas_por_estado = [];
foreach (array_keys($columnas) as $est) {
    $tareas_por_estado[$est] = pm_listar_tareas_proyecto($pdo, $proyecto_id, $est);
}

$page_title = 'Tablero — ' . $proyecto['nombre'];
require dirname(__DIR__, 2).'/views/proyectos/tablero.php';
