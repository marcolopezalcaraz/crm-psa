<?php

header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/usuarios_module.php';

$auth=new AuthMiddleware();
if($_SERVER['REQUEST_METHOD']!=='POST'){
    http_response_code(405);
    echo json_encode(['success'=>false,'message'=>'Método no permitido.']);
    exit;
}

try{
    if(!validateCSRFToken((string)($_POST['csrf_token']??'')))throw new InvalidArgumentException('La sesión del formulario venció. Recargá la página.');
    $service=perfil_usuario_service($pdo);$usuarioId=$auth->getUserId();$accion=(string)($_POST['accion']??'');
    if($accion==='perfil'){
        $result=$service->actualizarFoto($usuarioId,$_FILES['foto']??null);
        echo json_encode(['success'=>true,'message'=>'Foto de perfil actualizada correctamente.']+$result,JSON_UNESCAPED_UNICODE);
    }elseif($accion==='password'){
        $service->cambiarPassword($usuarioId,(string)($_POST['password_actual']??''),(string)($_POST['password_nueva']??''),(string)($_POST['password_confirmacion']??''));
        echo json_encode(['success'=>true,'message'=>'Contraseña actualizada correctamente.'],JSON_UNESCAPED_UNICODE);
    }elseif($accion==='eliminar_foto'){
        if(!$service->eliminarFoto($usuarioId))throw new RuntimeException('No se pudo eliminar la foto de perfil.');
        echo json_encode(['success'=>true,'message'=>'Foto de perfil eliminada.','photo_updated'=>true],JSON_UNESCAPED_UNICODE);
    }else throw new InvalidArgumentException('Acción de perfil no válida.');
}catch(InvalidArgumentException $e){
    http_response_code(422);echo json_encode(['success'=>false,'message'=>$e->getMessage()],JSON_UNESCAPED_UNICODE);
}catch(Throwable $e){
    app_log('error','No se pudo actualizar el perfil',['user_id'=>$auth->getUserId(),'exception'=>$e->getMessage()]);
    http_response_code(500);echo json_encode(['success'=>false,'message'=>'No se pudo actualizar el perfil. Intentá nuevamente.'],JSON_UNESCAPED_UNICODE);
}
