<?php
require_once dirname(__DIR__,2).'/includes/bootstrap.php';if(session_status()===PHP_SESSION_NONE)session_start();
require_once dirname(__DIR__,2).'/includes/config.php';require_once dirname(__DIR__,2).'/includes/db.php';require_once dirname(__DIR__,2).'/includes/auth_module.php';
$service=password_reset_service($pdo);$token=strtolower(trim((string)($_POST['token']??$_GET['token']??'')));$reset=$service->buscar($token);$error='';
if(empty($_SESSION['csrf_restablecer_password']))$_SESSION['csrf_restablecer_password']=bin2hex(random_bytes(32));
if($_SERVER['REQUEST_METHOD']==='POST'&&$reset){
    try{
        if(!hash_equals($_SESSION['csrf_restablecer_password'],(string)($_POST['csrf_token']??'')))throw new InvalidArgumentException('La sesión del formulario expiró. Vuelva a abrir el enlace del correo.');
        if($service->consumir($token,(string)($_POST['password_nueva']??''),(string)($_POST['password_confirmacion']??''))){unset($_SESSION['csrf_restablecer_password']);header('Location: '.AuthRoutes::login(['password_restablecida'=>1]));exit;}
        $reset=null;$error='El enlace ya fue utilizado o venció.';
    }catch(InvalidArgumentException$e){$error=$e->getMessage();}
}
$page_title='Restablecer contraseña';require dirname(__DIR__,2).'/views/auth/restablecer_password.php';
