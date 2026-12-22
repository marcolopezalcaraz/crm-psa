<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.view');

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$proyecto_id = (int) ($_GET['id'] ?? 0);
$puede_manage_tareas = $auth->hasPermission('pm.tareas.manage');

if ($proyecto_id <= 0 || !pm_puede_ver_proyecto($pdo, $user_id, $user_role, $proyecto_id)) {
    header('Location: '.ProyectoRoutes::index(['error'=>'Proyecto no encontrado o sin acceso.']));
    exit;
}

$mensaje = '';
if (isset($_GET['mensaje'])) {
    $mensajes = [
        'proyecto_creado' => 'Proyecto creado correctamente.',
        'proyecto_actualizado' => 'Proyecto actualizado.',
        'tarea_creada' => 'Tarea creada.',
        'tarea_actualizada' => 'Tarea actualizada.',
    ];
    $mensaje = $mensajes[$_GET['mensaje']] ?? '';
}
$error = $_GET['error'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_tarea'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $asignado_id = (int) ($_POST['asignado_id'] ?? 0) ?: null;
    $prioridad = $_POST['prioridad'] ?? 'media';
    $fecha_limite = $_POST['fecha_limite'] ?: null;
    $estado = 'pendiente';

    if ($titulo === '') {
        $error = 'El título de la tarea es obligatorio.';
    } elseif (!in_array($prioridad, PM_TAREA_PRIORIDADES, true)) {
        $error = 'Prioridad inválida.';
    } elseif (!pm_puede_gestionar_tarea($pdo, $user_id, $user_role, $proyecto_id, null, $puede_manage_tareas)) {
        $error = 'No puede crear tareas en este proyecto.';
    } elseif (!pm_usuario_asignable_proyecto($pdo, $proyecto_id, $asignado_id)) {
        $error = 'La tarea solo puede asignarse a un integrante del proyecto.';
    } else {
        $orden = pm_siguiente_orden_tarea($pdo, $proyecto_id, $estado);
        $pdo->prepare("
            INSERT INTO pm_tareas (proyecto_id, titulo, descripcion, asignado_id, estado, prioridad, fecha_limite, orden, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ")->execute([
            $proyecto_id,
            $titulo,
            $descripcion !== '' ? $descripcion : null,
            $asignado_id,
            $estado,
            $prioridad,
            $fecha_limite,
            $orden,
            $user_id,
        ]);
        header('Location: '.ProyectoRoutes::ver(['id'=>$proyecto_id,'mensaje'=>'tarea_creada']));
        exit;
    }
}

$proyecto = pm_obtener_proyecto($pdo, $proyecto_id);
$miembros = pm_listar_miembros($pdo, $proyecto_id);
$tareas = pm_listar_tareas_proyecto($pdo, $proyecto_id);
$usuarios = pm_usuarios_activos($pdo);
$puede_editar_proyecto = $auth->hasPermission('pm.proyectos.edit')
    && pm_puede_editar_proyecto($pdo, $user_id, $user_role, $proyecto_id);

$ids_miembros = array_column($miembros, 'user_id');

$page_title = $proyecto['nombre'];
require dirname(__DIR__, 2).'/views/proyectos/ver.php';
