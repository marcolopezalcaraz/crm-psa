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
$filtro_canal=trim((string)($_GET['canal']??'')); $filtro_tipo=trim((string)($_GET['tipo']??''));
$scope=CrmVisibility::contactScope($auth);$repo=contactos_repository($pdo); $contactos=$repo->listar($filtro_canal,$filtro_tipo,$scope); $metricas=$repo->metricas($scope);
$total_contactos=$metricas['total']??0; $contactos_clientes=$metricas['clientes']??0; $contactos_potenciales=$metricas['prospectos']??0;
$catalogos=$repo->catalogos($scope);$clientes=$catalogos['clientes'];$clientesPotenciales=$catalogos['prospectos'];
$formCrear=new ContactoFormViewModel(null,$clientes,$clientesPotenciales);
$formEditar=new ContactoFormViewModel(['id'=>''],$clientes,$clientesPotenciales);
$page_title='Contactos - Russell Bedford'; $page_description='Gestión de Contactos - Russell Bedford Paraguay'; $page_author='Russell Bedford Paraguay'; $include_datatables=true;
require dirname(__DIR__,3).'/views/contactos/contactos-dashboard.php';
