<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/contactos_module.php';
$auth=new AuthMiddleware(); $rbac=$auth->getRBAC();
if(!$rbac->hasPermission('contactos.create')){header('Location: unauthorized.php');exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: '.ContactoRoutes::dashboard());exit;}
$scope=CrmVisibility::contactScope($auth);$tipo=($_POST['tipo_cliente']??'')==='cliente'?'cliente':'prospecto';$entity=$tipo==='cliente'?'cliente':'prospecto';$entityId=(int)($_POST['cliente_id']??0);
try{if(!CrmVisibility::canAccessResponsibleRecord($pdo,$entity,$entityId,$scope))throw new InvalidArgumentException('Entidad no disponible.');contactos_service($pdo)->crear($_POST);header('Location: '.ContactoRoutes::dashboard(['success'=>1]));}
catch(Throwable $e){header('Location: '.ContactoRoutes::dashboard(['error'=>$e->getMessage(),'modal'=>'crear']));}
exit;
