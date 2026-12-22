<?php
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/contratos_module.php';

$auth=new AuthMiddleware();
$rbac=$auth->getRBAC();
if(!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))){header('Location: unauthorized.php');exit;}
$user_id=$auth->getUserId();$user_role=$auth->getUserRole();$user_name=$auth->getUserName();
$mensaje_error='';$mensaje_exito='';
$scope=CrmVisibility::responsibleScope($auth);
$customer_scope=CrmVisibility::customerScope($auth);
$controller=contratos_controller($pdo);$archivos=new ContratoArchivoService();
$oportunidadId=filter_input(INPUT_GET,'oportunidad_id',FILTER_VALIDATE_INT)?:null;
$oportunidadId=$oportunidadId&&CrmVisibility::canAccessResponsibleRecord($pdo,'oportunidad',(int)$oportunidadId,$scope)?$oportunidadId:null;
extract($controller->datosAlta($oportunidadId),EXTR_SKIP);
if($scope!==null)$responsables=array_values(array_filter($responsables??[],fn($u)=>(int)($u['id']??0)===$scope));
if($customer_scope!==null)$clientes=array_values(array_filter($clientes??[],fn($c)=>CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)($c['id']??0),$customer_scope)));
if($oportunidadId && !$oportunidad)$mensaje_error='Primero convierta el prospecto de la oportunidad ganada a cliente. Luego podrá crear el contrato.';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nuevoArchivo=null;
    try{
        if($scope!==null)$_POST['responsable_id']=$scope;
        $nuevoArchivo=$archivos->guardar($_FILES['archivo_pdf']??[]);
        $controller->crear($_POST,$nuevoArchivo,(int)$user_id);
        header('Location: '.ContratoRoutes::dashboard(['mensaje'=>'contrato_agregado']));exit;
    }catch(InvalidArgumentException $e){$mensaje_error=$e->getMessage();$archivos->eliminar($nuevoArchivo);}
    catch(Throwable $e){error_log('Error creando contrato: '.$e->getMessage());$mensaje_error='No se pudo crear el contrato.';$archivos->eliminar($nuevoArchivo);}
}
require dirname(__DIR__,3).'/views/contratos/agregar.php';
