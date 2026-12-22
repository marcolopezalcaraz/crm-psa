<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

header('Content-Type: application/json; charset=utf-8');

$auth = new AuthMiddleware();
if (!$auth->hasPermission('pm.view')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Sin permiso']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$puede_manage = $auth->hasPermission('pm.tareas.manage');

$tarea_id = (int) ($_POST['tarea_id'] ?? 0);
$estado = $_POST['estado'] ?? '';
$proyecto_id = (int) ($_POST['proyecto_id'] ?? 0);

if ($tarea_id <= 0 || $proyecto_id <= 0) {
    echo json_encode(['ok' => false, 'error' => 'Datos incompletos']);
    exit;
}

if (!in_array($estado, ['pendiente', 'en_progreso', 'completada'], true)) {
    echo json_encode(['ok' => false, 'error' => 'Estado no válido en tablero']);
    exit;
}

$tarea = pm_obtener_tarea($pdo, $tarea_id);
if (!$tarea || (int) $tarea['proyecto_id'] !== $proyecto_id) {
    echo json_encode(['ok' => false, 'error' => 'Tarea no encontrada']);
    exit;
}

$asignadoId = $tarea['asignado_id'] ? (int) $tarea['asignado_id'] : null;
if (!pm_puede_gestionar_tarea($pdo, $user_id, $user_role, $proyecto_id, $asignadoId, $puede_manage)) {
    echo json_encode(['ok' => false, 'error' => 'Sin permiso para mover esta tarea']);
    exit;
}

$orden = pm_siguiente_orden_tarea($pdo, $proyecto_id, $estado);
$pdo->prepare('UPDATE pm_tareas SET estado = ?, orden = ? WHERE id = ? AND proyecto_id = ?')
    ->execute([$estado, $orden, $tarea_id, $proyecto_id]);

echo json_encode(['ok' => true, 'estado' => $estado]);
