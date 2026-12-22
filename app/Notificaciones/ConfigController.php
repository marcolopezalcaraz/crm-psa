<?php
require_once dirname(__DIR__,2).'/includes/db.php';
require_once dirname(__DIR__,2).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,2).'/includes/notificaciones_module.php';
require_once dirname(__DIR__,2).'/app/Auth/AuthRoutes.php';

$auth=new AuthMiddleware();
if(!$auth->isAdmin()&&!$auth->hasPermission('notificaciones.admin')){header('Location: '.AuthRoutes::inicio());exit;}
$user_id=$auth->getUserId();$service=notification_service($pdo);$mensaje_error='';$mensaje_exito='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{$service->guardarConfiguracion($user_id,$_POST);$mensaje_exito='Configuración de notificaciones actualizada exitosamente.';}
    catch(InvalidArgumentException|PDOException $e){$mensaje_error=$e->getMessage();}
}
$configuracion=$service->configuracion($user_id);
require dirname(__DIR__,2).'/views/notificaciones/configuracion.php';
