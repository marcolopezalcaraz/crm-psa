<?php
require_once dirname(__DIR__,2).'/includes/bootstrap.php';if(session_status()===PHP_SESSION_NONE)session_start();
require_once dirname(__DIR__,2).'/includes/config.php';require_once dirname(__DIR__,2).'/includes/db.php';require_once dirname(__DIR__,2).'/includes/auth_module.php';require_once dirname(__DIR__,2).'/includes/password_reset_helper.php';
if(empty($_SESSION['csrf_recuperacion']))$_SESSION['csrf_recuperacion']=bin2hex(random_bytes(32));
$solicitudProcesada=false;$errorFormulario='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!hash_equals($_SESSION['csrf_recuperacion'],(string)($_POST['csrf_token']??'')))$errorFormulario='La sesión del formulario expiró. Vuelva a intentarlo.';
    else{password_reset_service($pdo)->solicitar((string)($_POST['email']??''),password_reset_ip_cliente());$solicitudProcesada=true;unset($_SESSION['csrf_recuperacion']);}
}
$page_title='Recuperar contraseña';require dirname(__DIR__,2).'/views/auth/solicitar_recuperacion.php';
