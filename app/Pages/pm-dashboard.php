<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.view');

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();

$mensaje = '';
if (isset($_GET['mensaje'])) {
    $mensajes = [
        'proyecto_creado' => 'Proyecto creado correctamente.',
        'proyecto_actualizado' => 'Proyecto actualizado correctamente.',
        'proyecto_archivado' => 'Proyecto archivado.',
        'tarea_creada' => 'Tarea creada correctamente.',
        'tarea_actualizada' => 'Tarea actualizada correctamente.',
        'tarea_eliminada' => 'Tarea eliminada.',
    ];
    $mensaje = $mensajes[$_GET['mensaje']] ?? '';
}
$mensaje_error = isset($_GET['error']) ? (string) $_GET['error'] : '';

$mostrar_archivados = isset($_GET['archivados']) && $_GET['archivados'] === '1';
$proyectos = pm_listar_proyectos($pdo, $user_id, $user_role, !$mostrar_archivados);
$mis_tareas_count = count(pm_listar_mis_tareas($pdo, $user_id, $user_role));

$page_title = 'Gestión de Proyectos';
$include_datatables = true;
require dirname(__DIR__, 2).'/views/proyectos/dashboard.php';
