<?php
require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/db.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/rbac_config.php';require_once 'includes/clientes_module.php';
$auth=new AuthMiddleware();if(!$auth->getUserId()||!$auth->getRBAC()->hasPermission('clientes.view')){http_response_code(403);echo '<div class="alert alert-danger">No autorizado</div>';exit;}
try{$id=filter_input(INPUT_GET,'cliente_id',FILTER_VALIDATE_INT);if(!$id)throw new InvalidArgumentException('ID de cliente no válido.');$scope=CrmVisibility::customerScope($auth);extract(clientes_controller($pdo)->detalle((int)$id,$scope));require dirname(__DIR__, 3).'/views/clientes/_detalle_simple.php';}
catch(Throwable $e){http_response_code(404);echo '<div class="alert alert-danger">'.htmlentities($e->getMessage()).'</div>';}
