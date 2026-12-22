<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__, 2).'/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();

// Destruir todas las variables de sesión
$_SESSION = array();

if (ini_get('session.use_cookies')) {
    $params=session_get_cookie_params();
    setcookie(session_name(),'',time()-42000,$params['path'],$params['domain'],$params['secure'],$params['httponly']);
}

// Destruir la sesión
session_destroy();

// Redirigir al login
header('Location: '.AuthRoutes::login());
exit;
?> 
