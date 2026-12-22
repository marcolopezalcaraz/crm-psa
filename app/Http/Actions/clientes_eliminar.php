<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/db.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/rbac_config.php';require_once 'includes/clientes_module.php';
$auth=new AuthMiddleware();if(!$auth->getRBAC()->hasAnyPermission(getActionPermissions('clientes_eliminar'))){header('Location: unauthorized.php');exit;}$crm_responsible_scope=CrmVisibility::customerScope($auth);
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: '.ClienteRoutes::dashboard(['error'=>'La actualización requiere POST.']));exit;}
try{$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);if(!$id||!CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)$id,$crm_responsible_scope))throw new InvalidArgumentException('ID de cliente no válido.');$accion=($_POST['accion']??'archivar')==='reactivar'?'reactivar':'archivar';$estado=clientes_controller($pdo)->cambiarEstado((int)$id,$accion);header('Location: '.ClienteRoutes::dashboard(['mensaje'=>$estado==='Activo'?'reactivado':'archivado']));}
catch(Throwable $e){header('Location: '.ClienteRoutes::dashboard(['error'=>$e->getMessage()]));}exit;
