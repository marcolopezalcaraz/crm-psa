<?php
require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();header('Content-Type: application/json; charset=utf-8');
require_once 'includes/db.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/rbac_config.php';require_once 'includes/oportunidades_module.php';
$auth=new AuthMiddleware();if(!$auth->getRBAC()->hasPermission('oportunidades.edit')){http_response_code(403);echo json_encode(['error'=>'No autorizado']);exit;}
try{$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id)throw new InvalidArgumentException('ID no válido.');$scope=CrmVisibility::responsibleScope($auth);echo json_encode(oportunidades_controller($pdo)->resumenConversion((int)$id,$scope),JSON_UNESCAPED_UNICODE);}
catch(Throwable $e){http_response_code(422);echo json_encode(['error'=>$e->getMessage()]);}
