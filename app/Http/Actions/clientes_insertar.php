<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/db.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/rbac_config.php';require_once 'includes/clientes_module.php';
$auth=new AuthMiddleware();if(!$auth->getRBAC()->hasAnyPermission(getActionPermissions('clientes_insertar'))){header('Location: unauthorized.php');exit;}$scope=CrmVisibility::customerScope($auth);
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: '.ClienteRoutes::dashboard(['error'=>'Método no permitido.']));exit;}
try{if($scope!==null)$_POST['gerente_id']=$scope;clientes_controller($pdo)->crear($_POST);header('Location: '.ClienteRoutes::dashboard(['mensaje'=>'insertado']));}
catch(Throwable $e){header('Location: '.ClienteRoutes::nuevo(['error'=>$e->getMessage()]));}exit;
