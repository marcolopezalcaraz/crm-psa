<?php
require_once 'includes/db.php';require_once 'includes/rbac_config.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/actividades_module.php';
header('Content-Type: application/json; charset=utf-8');$auth=new AuthMiddleware();$userId=(int)$auth->getUserId();if($userId<1){http_response_code(401);echo json_encode(['success'=>false,'message'=>'No autorizado']);exit;}$id=(int)($_GET['id']??0);$soloHoy=defined('ACTIVIDADES_SOLO_FECHA_HOY')?ACTIVIDADES_SOLO_FECHA_HOY:true;
try{$actividad=actividades_registro_service($pdo)->detallePropio($id,$userId,$soloHoy);echo json_encode(['success'=>true,'actividad'=>$actividad],JSON_UNESCAPED_UNICODE);}
catch(DomainException|InvalidArgumentException $e){http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()],JSON_UNESCAPED_UNICODE);}
catch(Throwable $e){error_log('Error obteniendo actividad: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo obtener la actividad.']);}
