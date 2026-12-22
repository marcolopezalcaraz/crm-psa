<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.view');

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$puede_manage = $auth->hasPermission('pm.tareas.manage');
$tarea_id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$tarea = $tarea_id > 0 ? pm_obtener_tarea($pdo, $tarea_id) : null;
if (!$tarea) {
    header('Location: '.ProyectoRoutes::index(['error'=>'Tarea no encontrada.']));
    exit;
}

$proyecto_id = (int) $tarea['proyecto_id'];
if (!pm_puede_ver_proyecto($pdo, $user_id, $user_role, $proyecto_id)) {
    header('Location: '.ProyectoRoutes::index(['error'=>'Sin acceso al proyecto.']));
    exit;
}

$asignadoId = $tarea['asignado_id'] ? (int) $tarea['asignado_id'] : null;
if (!pm_puede_gestionar_tarea($pdo, $user_id, $user_role, $proyecto_id, $asignadoId, $puede_manage)) {
    header('Location: '.ProyectoRoutes::ver(['id'=>$proyecto_id,'error'=>'No puede editar esta tarea.']));
    exit;
}

$miembros = pm_listar_miembros($pdo, $proyecto_id);
$mensaje_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $asignado_id = (int) ($_POST['asignado_id'] ?? 0) ?: null;
    $estado = $_POST['estado'] ?? 'pendiente';
    $prioridad = $_POST['prioridad'] ?? 'media';
    $fecha_limite = $_POST['fecha_limite'] ?: null;

    if ($titulo === '') {
        $mensaje_error = 'El título es obligatorio.';
    } elseif (!in_array($estado, PM_TAREA_ESTADOS, true)) {
        $mensaje_error = 'Estado inválido.';
    } elseif (!in_array($prioridad, PM_TAREA_PRIORIDADES, true)) {
        $mensaje_error = 'Prioridad inválida.';
    } elseif (!pm_usuario_asignable_proyecto($pdo, $proyecto_id, $asignado_id)) {
        $mensaje_error = 'La tarea solo puede asignarse a un integrante del proyecto.';
    } else {
        $pdo->prepare("
            UPDATE pm_tareas
            SET titulo = ?, descripcion = ?, asignado_id = ?, estado = ?, prioridad = ?, fecha_limite = ?
            WHERE id = ? AND proyecto_id = ?
        ")->execute([
            $titulo,
            $descripcion !== '' ? $descripcion : null,
            $asignado_id,
            $estado,
            $prioridad,
            $fecha_limite,
            $tarea_id,
            $proyecto_id,
        ]);
        header('Location: '.ProyectoRoutes::ver(['id'=>$proyecto_id,'mensaje'=>'tarea_actualizada']));
        exit;
    }
    $tarea = array_merge($tarea, $_POST);
}

$page_title = 'Editar tarea';
require dirname(__DIR__, 2).'/views/proyectos/tarea-editar.php';
