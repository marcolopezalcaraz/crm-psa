<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/contactos_module.php';
$auth=new AuthMiddleware(); $rbac=$auth->getRBAC();
if(!$rbac->hasPermission('contactos.delete')){header('Location: '.AuthRoutes::accesoDenegado());exit;}
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$scope=CrmVisibility::contactScope($auth);
try{if(!$id||!CrmVisibility::canAccessContact($pdo,(int)$id,$scope))throw new InvalidArgumentException('Contacto no válido.');$nombre=contactos_service($pdo)->eliminar($id);header('Location: '.ContactoRoutes::dashboard(['success'=>3,'deleted'=>$nombre]));}
catch(Throwable $e){header('Location: '.ContactoRoutes::dashboard(['error'=>$e->getMessage()]));}
exit;
