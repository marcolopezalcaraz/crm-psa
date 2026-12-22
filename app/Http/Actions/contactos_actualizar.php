<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/contactos_module.php';
$auth=new AuthMiddleware(); $rbac=$auth->getRBAC();
if(!$rbac->hasPermission('contactos.edit')){header('Location: '.AuthRoutes::accesoDenegado());exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: '.ContactoRoutes::dashboard());exit;}
$id=filter_input(INPUT_POST,'contacto_id',FILTER_VALIDATE_INT);$scope=CrmVisibility::contactScope($auth);
try{$entity=(($_POST['tipo_cliente']??'')==='cliente')?'cliente':'prospecto';if(!$id||!CrmVisibility::canAccessContact($pdo,(int)$id,$scope)||!CrmVisibility::canAccessResponsibleRecord($pdo,$entity,(int)($_POST['cliente_id']??0),$scope))throw new InvalidArgumentException('Contacto no válido.');contactos_service($pdo)->actualizar($id,$_POST);header('Location: '.ContactoRoutes::dashboard(['success'=>2]));}
catch(Throwable $e){header('Location: '.ContactoRoutes::dashboard(['error'=>$e->getMessage(),'modal'=>'editar','contacto'=>(int)$id]));}
exit;
