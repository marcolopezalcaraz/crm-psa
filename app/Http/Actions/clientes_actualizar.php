<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/db.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/rbac_config.php';require_once 'includes/clientes_module.php';
$auth=new AuthMiddleware();if(!$auth->getRBAC()->hasAnyPermission(getActionPermissions('clientes_actualizar'))){header('Location: unauthorized.php');exit;}$scope=CrmVisibility::customerScope($auth);
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: '.ClienteRoutes::dashboard(['error'=>'Método no permitido.']));exit;}
try{$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);if(!$id||!CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)$id,$scope))throw new InvalidArgumentException('ID de cliente no válido.');if($scope!==null)$_POST['gerente_id']=$scope;clientes_controller($pdo)->actualizar((int)$id,$_POST);header('Location: '.ClienteRoutes::dashboard(['mensaje'=>'actualizado']));}
catch(Throwable $e){$id=(int)($_POST['id']??0);header('Location: '.ClienteRoutes::editar($id,['error'=>$e->getMessage()]));}exit;
