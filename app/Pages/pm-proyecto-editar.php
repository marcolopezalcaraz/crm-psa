<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.proyectos.edit');

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$proyecto_id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($proyecto_id <= 0 || !pm_puede_ver_proyecto($pdo, $user_id, $user_role, $proyecto_id)) {
    header('Location: '.ProyectoRoutes::index(['error'=>'Proyecto no encontrado o sin acceso.']));
    exit;
}
if (!pm_puede_editar_proyecto($pdo, $user_id, $user_role, $proyecto_id)) {
    header('Location: '.ProyectoRoutes::ver(['id'=>$proyecto_id,'error'=>'No puede editar este proyecto.']));
    exit;
}

$proyecto = pm_obtener_proyecto($pdo, $proyecto_id);
$mensaje_error = '';
$usuarios = pm_usuarios_activos($pdo);
$miembros_actuales = array_column(pm_listar_miembros($pdo, $proyecto_id), 'user_id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $responsable_id = (int) ($_POST['responsable_id'] ?? 0);
    $estado = $_POST['estado'] ?? 'activo';
    $fecha_inicio = $_POST['fecha_inicio'] ?: null;
    $fecha_fin = $_POST['fecha_fin'] ?: null;
    $miembros = $_POST['miembros'] ?? [];

    $error_periodo = pm_validar_periodo($fecha_inicio, $fecha_fin);
    if ($nombre === '') {
        $mensaje_error = 'El nombre es obligatorio.';
    } elseif (!in_array($estado, PM_PROYECTO_ESTADOS, true)) {
        $mensaje_error = 'Estado inválido.';
    } elseif ($responsable_id <= 0) {
        $mensaje_error = 'Seleccione un responsable.';
    } elseif (!pm_usuario_activo($pdo, $responsable_id)) {
        $mensaje_error = 'Responsable no válido.';
    } elseif ($error_periodo !== null) {
        $mensaje_error = $error_periodo;
    } else {
        $pdo->beginTransaction();
        try {
            $pdo->prepare("
                UPDATE pm_proyectos
                SET nombre = ?, descripcion = ?, responsable_id = ?, estado = ?, fecha_inicio = ?, fecha_fin = ?
                WHERE id = ?
            ")->execute([
                $nombre,
                $descripcion !== '' ? $descripcion : null,
                $responsable_id,
                $estado,
                $fecha_inicio,
                $fecha_fin,
                $proyecto_id,
            ]);
            pm_sync_miembros_proyecto($pdo, $proyecto_id, $responsable_id, is_array($miembros) ? $miembros : []);
            $pdo->commit();
            header('Location: '.ProyectoRoutes::ver(['id'=>$proyecto_id,'mensaje'=>'proyecto_actualizado']));
            exit;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $mensaje_error = 'No se pudo actualizar el proyecto.';
        }
    }
    $proyecto = array_merge($proyecto, $_POST);
} else {
    $_POST = $proyecto;
    $_POST['miembros'] = array_filter($miembros_actuales, fn($uid) => (int) $uid !== (int) $proyecto['responsable_id']);
}

$page_title = 'Editar proyecto';
require dirname(__DIR__, 2).'/views/proyectos/editar.php';
