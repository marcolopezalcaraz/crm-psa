<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once dirname(__DIR__,3).'/includes/db.php';require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';require_once dirname(__DIR__,3).'/includes/rbac_config.php';require_once dirname(__DIR__,3).'/includes/seguimientos_module.php';require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
$auth=new AuthMiddleware();if(!$auth->getRBAC()->hasAnyPermission(getActionPermissions('seguimiento_insertar'))){header('Location: '.AuthRoutes::accesoDenegado());exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: '.SeguimientoRoutes::dashboard());exit;}
$scope=CrmVisibility::responsibleScope($auth);$customerScope=CrmVisibility::customerScope($auth);if($scope!==null)$_POST['responsable_id']=$scope;
try{if(!CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)($_POST['cliente_id']??0),$customerScope))throw new InvalidArgumentException('Cliente no disponible.');seguimientos_service($pdo)->crear($_POST);$_SESSION['success']='Seguimiento creado exitosamente.';header('Location: '.SeguimientoRoutes::dashboard());}
catch(InvalidArgumentException$e){$_SESSION['error']=$e->getMessage();header('Location: '.SeguimientoRoutes::nuevo());}
catch(Throwable$e){app_log('error','Error creando seguimiento',['exception'=>$e->getMessage()]);$_SESSION['error']='No se pudo crear el seguimiento.';header('Location: '.SeguimientoRoutes::nuevo());}exit;
