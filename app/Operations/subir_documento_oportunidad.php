<?php
require_once dirname(__DIR__, 2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'includes/db.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/oportunidades_module.php';
$auth=new AuthMiddleware();
if(!$auth->hasPermission('oportunidades.edit')){http_response_code(403);echo json_encode(['error'=>'Sin permiso.']);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['error'=>'Método no permitido.']);exit;}
try{
    $id=filter_input(INPUT_POST,'oportunidad_id',FILTER_VALIDATE_INT);
    $scope=CrmVisibility::responsibleScope($auth);if(!$id||!CrmVisibility::canAccessResponsibleRecord($pdo,'oportunidad',(int)$id,$scope))throw new InvalidArgumentException('Oportunidad no válida.');
    $documentoId=oportunidades_documentos_service($pdo)->subir((int)$id,$_FILES['documento']??[],(string)($_POST['tipo_documento']??''),(string)($_POST['descripcion']??''),(int)$auth->getUserId());
    echo json_encode(['success'=>true,'documento_id'=>$documentoId]);
}catch(InvalidArgumentException|RuntimeException $e){http_response_code(422);echo json_encode(['error'=>$e->getMessage()]);}
catch(Throwable $e){app_log('error','Error subiendo documento de oportunidad',['exception'=>$e->getMessage()]);http_response_code(500);echo json_encode(['error'=>'No se pudo guardar el documento.']);}
