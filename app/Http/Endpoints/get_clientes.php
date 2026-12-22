<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'includes/db.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/rbac_config.php';require_once 'includes/clientes_module.php';
$auth=new AuthMiddleware();$rbac=$auth->getRBAC();if(!$auth->getUserId()||(!$rbac->hasPermission('clientes.view')&&!$rbac->hasPermission('actividades.view'))){http_response_code(403);echo json_encode(['error'=>'No autorizado']);exit;}
try{$scope=CrmVisibility::customerScope($auth);echo json_encode(clientes_controller($pdo)->buscar(trim((string)($_GET['search']??'')),$scope),JSON_UNESCAPED_UNICODE);}
catch(Throwable $e){http_response_code(500);echo json_encode(['error'=>'Error al cargar clientes']);}
