<?php
require_once dirname(__DIR__,2).'/includes/db.php';
require_once dirname(__DIR__,2).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,2).'/includes/notificaciones_module.php';

header('Content-Type: application/json; charset=utf-8');
$auth=new AuthMiddleware();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['success'=>false,'message'=>'Método no permitido']);exit;}
$id=(int)($_POST['notificacion_id']??0);
if($id<=0){http_response_code(400);echo json_encode(['success'=>false,'message'=>'ID de notificación inválido']);exit;}
try{
    $ok=notification_service($pdo)->marcarLeida($id,$auth->getUserId());
    echo json_encode(['success'=>$ok,'message'=>$ok?'Notificación marcada como leída':'La notificación ya estaba leída o no pertenece al usuario']);
}catch(Throwable $e){http_response_code(500);echo json_encode(['success'=>false,'message'=>'Error interno del servidor']);}
