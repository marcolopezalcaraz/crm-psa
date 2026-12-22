<?php
require_once dirname(__DIR__, 2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'includes/db.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/oportunidades_module.php';
$auth=new AuthMiddleware();
if(!$auth->hasPermission('oportunidades.edit')){http_response_code(403);echo json_encode(['error'=>'No autorizado']);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['error'=>'Método no permitido']);exit;}
try{
    $id=filter_input(INPUT_POST,'documento_id',FILTER_VALIDATE_INT);
    if(!$id)throw new InvalidArgumentException('ID de documento requerido.');
    $service=oportunidades_documentos_service($pdo);$documento=$service->obtener((int)$id);$scope=CrmVisibility::responsibleScope($auth);if(!CrmVisibility::canAccessResponsibleRecord($pdo,'oportunidad',(int)($documento['oportunidad_id']??0),$scope))throw new InvalidArgumentException('Documento no encontrado.');$documento=$service->eliminar((int)$id);
    echo json_encode(['success'=>true,'message'=>'Documento eliminado exitosamente','documento'=>['id'=>(int)$id,'nombre_original'=>$documento['nombre_original']]]);
}catch(Throwable $e){http_response_code(400);echo json_encode(['error'=>$e->getMessage()]);}
