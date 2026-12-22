<?php
require_once dirname(__DIR__,2).'/includes/db.php';
require_once dirname(__DIR__,2).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,2).'/includes/notificaciones_module.php';
require_once dirname(__DIR__,2).'/app/Auth/AuthRoutes.php';

$auth=new AuthMiddleware();
if(!$auth->isAdmin()&&!$auth->hasPermission('notificaciones.admin')){header('Location: '.AuthRoutes::inicio());exit;}
$service=notification_service($pdo);$mensaje_error='';$mensaje_exito='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{$mensaje_exito=$service->accionAdmin((string)($_POST['action']??''),(int)($_POST['notificacion_id']??0),(int)($_POST['user_id']??0));}
    catch(InvalidArgumentException|PDOException $e){$mensaje_error=$e->getMessage();}
}
$filtro_tipo=(string)($_GET['tipo']??'');$filtro_estado=(string)($_GET['estado']??'');$filtro_usuario=(string)($_GET['usuario_id']??'');$filtro_fecha_desde=(string)($_GET['fecha_desde']??'');$filtro_fecha_hasta=(string)($_GET['fecha_hasta']??'');
$data=$service->dashboard(['tipo'=>$filtro_tipo,'estado'=>$filtro_estado,'usuario_id'=>$filtro_usuario,'fecha_desde'=>$filtro_fecha_desde,'fecha_hasta'=>$filtro_fecha_hasta]);
$notificaciones=$data['notificaciones'];$usuarios=$data['usuarios'];$stats=$data['stats'];
require dirname(__DIR__,2).'/views/notificaciones/dashboard.php';
