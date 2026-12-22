<?php
require_once 'includes/db.php';require_once 'includes/rbac_config.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/actividades_module.php';
$auth=new AuthMiddleware();$auth->requirePermission('detallado.view');$user_name=$auth->getUserName();$user_role=$auth->getUserRole();$user_id=$auth->getUserId();
$mes_actual=(string)($_GET['mes']??date('Y-m'));if(!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/',$mes_actual))$mes_actual=date('Y-m');$usuario_filtro=(int)($_GET['usuario']??0);
extract((new DetalladoDashboardController($pdo))->cargar($usuario_filtro,$mes_actual));
require dirname(__DIR__,2).'/views/actividades/admin_detallado_dashboard.php';
