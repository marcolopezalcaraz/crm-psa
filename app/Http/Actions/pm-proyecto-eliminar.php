<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.proyectos.delete');

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$proyecto_id = (int) ($_GET['id'] ?? 0);
$accion = $_GET['accion'] ?? 'archivar';

if ($proyecto_id <= 0 || !pm_puede_ver_proyecto($pdo, $user_id, $user_role, $proyecto_id)) {
    header('Location: '.ProyectoRoutes::index(['error'=>'Proyecto no encontrado.']));
    exit;
}

if (!pm_es_admin_rol($user_role) && !pm_puede_editar_proyecto($pdo, $user_id, $user_role, $proyecto_id)) {
    header('Location: '.ProyectoRoutes::index(['error'=>'Sin permiso.']));
    exit;
}

if ($accion === 'borrar' && pm_es_admin_rol($user_role)) {
    $pdo->prepare('DELETE FROM pm_tareas WHERE proyecto_id = ?')->execute([$proyecto_id]);
    $pdo->prepare('DELETE FROM pm_proyecto_miembros WHERE proyecto_id = ?')->execute([$proyecto_id]);
    $pdo->prepare('DELETE FROM pm_proyectos WHERE id = ?')->execute([$proyecto_id]);
    header('Location: '.ProyectoRoutes::index(['mensaje'=>'proyecto_archivado']));
} else {
    $pdo->prepare("UPDATE pm_proyectos SET estado = 'archivado' WHERE id = ?")->execute([$proyecto_id]);
    header('Location: '.ProyectoRoutes::index(['mensaje'=>'proyecto_archivado']));
}
exit;
