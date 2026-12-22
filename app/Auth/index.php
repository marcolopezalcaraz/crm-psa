<?php
require_once dirname(__DIR__,2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once dirname(__DIR__,2).'/includes/config.php';
require_once dirname(__DIR__,2).'/includes/db.php';
require_once dirname(__DIR__,2).'/includes/auth_module.php';

$error='';$service=auth_service($pdo);
if($_SERVER['REQUEST_METHOD']==='POST'){
    $ventana=300;$maxIntentos=5;$ahora=time();
    $intentos=array_values(array_filter($_SESSION['login_attempts']??[],fn($ts)=>$ahora-(int)$ts<$ventana));
    if(count($intentos)>=$maxIntentos)$error='Demasiados intentos. Espera unos minutos antes de volver a intentar.';
    else{
        $user=$service->autenticar((string)($_POST['email']??''),(string)($_POST['password']??''));
        if($user){
            session_regenerate_id(true);$_SESSION['user_id']=$user['id'];$_SESSION['user_rol']=$user['rol'];$_SESSION['user_name']=$user['name'];$_SESSION['debe_cambiar_password']=!empty($user['debe_cambiar_password']);$_SESSION['last_activity']=$ahora;$_SESSION['last_regeneration']=$ahora;unset($_SESSION['login_attempts']);
            header('Location: '.($_SESSION['debe_cambiar_password']?AuthRoutes::cambiarPasswordObligatorio():$service->destinoPorRol((string)$user['rol'])));exit;
        }
        $intentos[]=$ahora;$_SESSION['login_attempts']=$intentos;$error='Credenciales incorrectas o usuario inactivo.';
    }
}
$page_title='Iniciar Sesión';
require dirname(__DIR__,2).'/views/auth/login.php';
