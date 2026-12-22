<?php
if (!isset($auth)) throw new RuntimeException('AuthMiddleware no está inicializado.');
require_once dirname(__DIR__).'/app/Navigation/TopbarNavigation.php';
require_once dirname(__DIR__).'/app/Usuarios/PerfilUsuarioRoutes.php';
$user_name = $auth->getUserName();
$user_email = $auth->getUserEmail();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();
$user_is_super_admin = method_exists($auth, 'isSuperAdmin') && $auth->isSuperAdmin();
$user_initials = TopbarNavigation::initials($user_name);
$profile_update_url=PerfilUsuarioRoutes::actualizar();$profile_photo_url=PerfilUsuarioRoutes::foto();$profile_csrf=generateCSRFToken();
require dirname(__DIR__).'/views/navigation/topbar.php';
