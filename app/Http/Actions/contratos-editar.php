<?php
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/contratos_module.php';

$auth=new AuthMiddleware();
$rbac=$auth->getRBAC();
if(!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))){header('Location: unauthorized.php');exit;}
$user_id=$auth->getUserId();$user_role=$auth->getUserRole();$user_name=$auth->getUserName();
$contrato_id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if(!$contrato_id){header('Location: '.ContratoRoutes::dashboard());exit;}
$crm_responsible_scope=CrmVisibility::responsibleScope($auth);
$customer_scope=CrmVisibility::customerScope($auth);
if(!CrmVisibility::canAccessResponsibleRecord($pdo,'contrato',(int)$contrato_id,$crm_responsible_scope)){header('Location: '.ContratoRoutes::dashboard(['error'=>'contrato_no_encontrado']));exit;}
$controller=contratos_controller($pdo);$archivos=new ContratoArchivoService();$mensaje_error='';$mensaje_exito='';
try{extract($controller->datosEdicion($contrato_id),EXTR_SKIP);}catch(InvalidArgumentException $e){header('Location: '.ContratoRoutes::dashboard(['error'=>'contrato_no_encontrado']));exit;}
if($crm_responsible_scope!==null)$responsables=array_values(array_filter($responsables??[],fn($u)=>(int)($u['id']??0)===$crm_responsible_scope));
if($customer_scope!==null)$clientes=array_values(array_filter($clientes??[],fn($c)=>CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)($c['id']??0),$customer_scope)));
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nuevoArchivo=null;$archivoAnterior=$contrato['archivo_pdf']??null;
    try{
        if($crm_responsible_scope!==null)$_POST['responsable_id']=$crm_responsible_scope;
        $nuevoArchivo=$archivos->guardar($_FILES['archivo_pdf']??[]);
        $controller->actualizar($contrato_id,$_POST,$nuevoArchivo,(int)$user_id);
        if($nuevoArchivo)$archivos->eliminar($archivoAnterior);
        $mensaje_exito='Contrato actualizado correctamente.';
        extract($controller->datosEdicion($contrato_id),EXTR_OVERWRITE);
    }catch(InvalidArgumentException $e){$mensaje_error=$e->getMessage();$archivos->eliminar($nuevoArchivo);}
    catch(Throwable $e){error_log('Error actualizando contrato: '.$e->getMessage());$mensaje_error='No se pudo actualizar el contrato.';$archivos->eliminar($nuevoArchivo);}
}
require dirname(__DIR__,3).'/views/contratos/editar.php';
