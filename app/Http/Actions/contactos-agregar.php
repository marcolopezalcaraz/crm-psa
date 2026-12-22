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
$scope=CrmVisibility::contactScope($auth);$catalogos=contactos_repository($pdo)->catalogos($scope); $clientes=$catalogos['clientes']; $clientesPotenciales=$catalogos['prospectos'];
$page_title='Agregar Contacto - Russell Bedford'; $page_description='Agregar Nuevo Contacto - Russell Bedford Paraguay'; $page_author='Russell Bedford Paraguay';
$form=new ContactoFormViewModel(null,$clientes,$clientesPotenciales);
require dirname(__DIR__,3).'/views/contactos/contactos-agregar.php';
