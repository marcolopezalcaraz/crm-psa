<?php
require_once dirname(__DIR__,2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once dirname(__DIR__,2).'/includes/config.php';
require_once dirname(__DIR__,2).'/includes/db.php';
require_once dirname(__DIR__,2).'/includes/auth_module.php';
if(empty($_SESSION['user_id'])){header('Location: '.AuthRoutes::login());exit;}
$service=auth_service($pdo);$user=$service->usuarioActivo((int)$_SESSION['user_id']);
if(!$user){session_destroy();header('Location: '.AuthRoutes::login());exit;}
if(empty($user['debe_cambiar_password'])){$_SESSION['debe_cambiar_password']=false;header('Location: '.$service->destinoPorRol((string)$user['rol']));exit;}
if(empty($_SESSION['csrf_cambiar_password']))$_SESSION['csrf_cambiar_password']=bin2hex(random_bytes(32));
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{
        if(!hash_equals($_SESSION['csrf_cambiar_password'],(string)($_POST['csrf_token']??'')))throw new InvalidArgumentException('La sesión del formulario expiró. Vuelva a intentarlo.');
        $service->cambiarPasswordObligatorio((int)$user['id'],(string)($_POST['password_nueva']??''),(string)($_POST['password_confirmacion']??''));
        unset($_SESSION['csrf_cambiar_password']);$_SESSION['debe_cambiar_password']=false;session_regenerate_id(true);header('Location: '.$service->destinoPorRol((string)$user['rol']));exit;
    }catch(InvalidArgumentException|RuntimeException $e){$error=$e->getMessage();}
}
$page_title='Cambiar contraseña';
require dirname(__DIR__,2).'/views/auth/cambiar_password_obligatorio.php';
