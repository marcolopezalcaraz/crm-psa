<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/pm_helper.php';

$auth = new AuthMiddleware();
$auth->requirePermission('pm.view');

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$tareas = pm_listar_mis_tareas($pdo, $user_id, $user_role);

$page_title = 'Mis tareas';
$include_datatables = count($tareas) > 0;
require dirname(__DIR__, 2).'/views/proyectos/mis-tareas.php';
