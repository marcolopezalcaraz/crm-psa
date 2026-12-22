<?php
require_once dirname(__DIR__, 2).'/includes/db.php';
require_once dirname(__DIR__, 2).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 2).'/includes/rbac_config.php';
require_once dirname(__DIR__, 2).'/includes/contratos_module.php';

$auth=new AuthMiddleware();
$auth->requirePermission('contratos.delete');
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if(!$id){header('Location: '.ContratoRoutes::dashboard(['error'=>'id_invalido']));exit;}
$crmResponsibleScope=CrmVisibility::responsibleScope($auth);
if(!CrmVisibility::canAccessResponsibleRecord($pdo,'contrato',(int)$id,$crmResponsibleScope)){header('Location: '.ContratoRoutes::dashboard(['error'=>'contrato_no_encontrado']));exit;}
$repo=new ContratoRepository($pdo);
$contrato=$repo->buscar($id);
if(!$contrato){header('Location: '.ContratoRoutes::dashboard(['error'=>'contrato_no_encontrado']));exit;}
$dependencias=$repo->dependencias($id);
$mensaje_error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{
        $archivo=contratos_service($pdo)->eliminar($id);
        (new ContratoArchivoService())->eliminar($archivo);
        header('Location: '.ContratoRoutes::dashboard(['mensaje'=>'contrato_eliminado']));exit;
    }catch(InvalidArgumentException $e){$mensaje_error=$e->getMessage();}
    catch(Throwable $e){error_log('Error eliminando contrato: '.$e->getMessage());$mensaje_error='No se pudo eliminar el contrato.';}
}
$page_title='Eliminar contrato';
require dirname(__DIR__, 2).'/views/contratos/eliminar.php';
