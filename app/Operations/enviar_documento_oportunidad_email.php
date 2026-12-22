<?php
require_once dirname(__DIR__, 2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'includes/db.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/rbac_config.php';
require_once 'includes/oportunidades_module.php';
$auth=new AuthMiddleware();
if(!$auth->getRBAC()->hasPermission('oportunidades.edit')){http_response_code(403);echo json_encode(['success'=>false,'error'=>'Sin permiso para enviar documentos de oportunidades.']);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['success'=>false,'error'=>'Método no permitido']);exit;}
try{
    $data=json_decode(file_get_contents('php://input'),true);
    if(!is_array($data))throw new InvalidArgumentException('JSON inválido.');
    $scope=CrmVisibility::responsibleScope($auth);$oportunidadId=(int)($data['oportunidad_id']??0);if(!CrmVisibility::canAccessResponsibleRecord($pdo,'oportunidad',$oportunidadId,$scope))throw new InvalidArgumentException('Oportunidad no disponible.');
    $id=oportunidades_documentos_email_service($pdo)->enviar($data,(int)$auth->getUserId());
    echo json_encode(['success'=>true,'message'=>'Correo enviado correctamente.','envio_id'=>$id]);
}catch(InvalidArgumentException $e){http_response_code(400);echo json_encode(['success'=>false,'error'=>$e->getMessage()]);}
catch(Throwable $e){error_log('enviar_documento_oportunidad_email: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'error'=>'No se pudo enviar el correo: '.$e->getMessage()]);}
