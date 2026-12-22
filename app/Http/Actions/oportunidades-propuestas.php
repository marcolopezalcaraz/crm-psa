<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/oportunidades_module.php';
$auth=new AuthMiddleware();$rbac=$auth->getRBAC();
if(!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))){header('Location: '.AuthRoutes::accesoDenegado());exit;}
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['actualizar_cotizacion_usd'])&&$rbac->hasPermission('oportunidades.edit')){
    oportunidades_propuestas_cotizacion_usd_dia($pdo,true);header('Location: '.OportunidadRoutes::propuestas(['mensaje'=>'cotizacion_actualizada']));exit;
}
$solo_con_adjunto=($_GET['solo_adjunto']??'')==='1';$ver_historicas=($_GET['historicas']??'')==='1';
$scope=CrmVisibility::responsibleScope($auth);extract(oportunidades_controller($pdo)->datosPropuestas($pdo,$ver_historicas,$solo_con_adjunto,$scope));
$puede_enviar_doc_oportunidad=$rbac->hasPermission('oportunidades.edit');
$page_title='Propuestas | Russell Bedford Paraguay';$page_description='Oportunidades en etapa Propuesta - Russell Bedford Paraguay';$page_author='Russell Bedford Paraguay';$include_datatables=true;
require dirname(__DIR__,3).'/views/oportunidades/propuestas.php';
