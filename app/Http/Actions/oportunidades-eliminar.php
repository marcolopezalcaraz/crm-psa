<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/db.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/rbac_config.php';
require_once 'includes/oportunidades_module.php';

$auth=new AuthMiddleware();
if(!$auth->getRBAC()->hasAnyPermission(getActionPermissions('oportunidades_eliminar'))){header('Location: '.AuthRoutes::accesoDenegado());exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: '.OportunidadRoutes::dashboard(['error'=>'Solicitud de eliminación no válida']));exit;}
try{
    $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
    $scope=CrmVisibility::responsibleScope($auth);if(!$id||!CrmVisibility::canAccessResponsibleRecord($pdo,'oportunidad',(int)$id,$scope))throw new InvalidArgumentException('ID de oportunidad no proporcionado.');
    $titulo=oportunidades_service($pdo)->eliminar((int)$id);
    header('Location: '.OportunidadRoutes::dashboard(['mensaje'=>'oportunidad_eliminada','nombre'=>$titulo]));
}catch(Throwable $e){header('Location: '.OportunidadRoutes::dashboard(['error'=>$e->getMessage()]));}
exit;
