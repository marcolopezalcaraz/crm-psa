<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.proyectos.create');

$user_id = $auth->getUserId();
$mensaje_error = '';
$usuarios = pm_usuarios_activos($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $responsable_id = (int) ($_POST['responsable_id'] ?? 0);
    $fecha_inicio = $_POST['fecha_inicio'] ?: null;
    $fecha_fin = $_POST['fecha_fin'] ?: null;
    $miembros = $_POST['miembros'] ?? [];
    if (!is_array($miembros)) {
        $miembros = [];
    }

    $error_periodo = pm_validar_periodo($fecha_inicio, $fecha_fin);
    if ($nombre === '') {
        $mensaje_error = 'El nombre del proyecto es obligatorio.';
    } elseif ($responsable_id <= 0) {
        $mensaje_error = 'Seleccione un responsable.';
    } elseif ($error_periodo !== null) {
        $mensaje_error = $error_periodo;
    } else {
        if (!pm_usuario_activo($pdo, $responsable_id)) {
            $mensaje_error = 'Responsable no válido.';
        } else {
            $pdo->beginTransaction();
            try {
                $pdo->prepare("
                    INSERT INTO pm_proyectos (nombre, descripcion, responsable_id, fecha_inicio, fecha_fin, created_by)
                    VALUES (?, ?, ?, ?, ?, ?)
                ")->execute([
                    $nombre,
                    $descripcion !== '' ? $descripcion : null,
                    $responsable_id,
                    $fecha_inicio,
                    $fecha_fin,
                    $user_id,
                ]);
                $proyectoId = (int) $pdo->lastInsertId();
                pm_sync_miembros_proyecto($pdo, $proyectoId, $responsable_id, $miembros);
                $pdo->commit();
                header('Location: '.ProyectoRoutes::ver(['id'=>$proyectoId,'mensaje'=>'proyecto_creado']));
                exit;
            } catch (Throwable $e) {
                $pdo->rollBack();
                $mensaje_error = 'No se pudo crear el proyecto.';
            }
        }
    }
}

$page_title = 'Nuevo proyecto';
require dirname(__DIR__, 2).'/views/proyectos/crear.php';
