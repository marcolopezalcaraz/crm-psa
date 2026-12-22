<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/contactos_module.php';
require_once dirname(__DIR__,2).'/Contactos/ContactoFormViewModel.php';
$auth=new AuthMiddleware(); $rbac=$auth->getRBAC();
$user_id=$auth->getUserId(); $user_role=$auth->getUserRole(); $user_name=$auth->getUserName();
if(!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))){header('Location: unauthorized.php');exit;}
$contactoId=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$contactoId){header('Location: '.ContactoRoutes::dashboard());exit;}
$scope=CrmVisibility::contactScope($auth);$repo=contactos_repository($pdo); $contacto=$repo->buscar($contactoId,$scope);
if(!$contacto){header('Location: '.ContactoRoutes::dashboard(['error'=>'Contacto no encontrado.']));exit;}
$catalogos=$repo->catalogos($scope); $clientes=$catalogos['clientes']; $clientesPotenciales=$catalogos['prospectos'];
$form=new ContactoFormViewModel($contacto,$clientes,$clientesPotenciales);
$error=is_string($_GET['error']??null)?$_GET['error']:'';
require dirname(__DIR__,3).'/views/contactos/contactos-editar.php';
