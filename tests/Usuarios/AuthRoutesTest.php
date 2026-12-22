<?php

require_once dirname(__DIR__, 2).'/app/Auth/AuthRoutes.php';
require_once dirname(__DIR__, 2).'/app/Http/RouteRegistry.php';

function authRouteAssert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

authRouteAssert(AuthRoutes::login() === '/acceso', 'El acceso debe utilizar /acceso.');
authRouteAssert(AuthRoutes::logout() === '/salir', 'La salida debe utilizar /salir.');
authRouteAssert(AuthRoutes::inicio() === '/inicio', 'El inicio debe utilizar /inicio.');
authRouteAssert(
    AuthRoutes::login(['password_restablecida' => 1]) === '/acceso?password_restablecida=1',
    'La ruta de acceso debe conservar sus parámetros.'
);
authRouteAssert(
    AuthRoutes::restablecerPasswordPublico(['token' => 'abc']) === '/restablecer-password?token=abc',
    'El correo debe utilizar la ruta pública limpia.'
);

$expected = [
    '' => 'app/Auth/index.php',
    'acceso' => 'app/Auth/index.php',
    'salir' => 'app/Http/Actions/logout.php',
    'recuperar-password' => 'app/Auth/solicitar-recuperacion.php',
    'restablecer-password' => 'app/Auth/restablecer-password.php',
    'cambiar-password' => 'app/Auth/cambiar-password-obligatorio.php',
    'acceso-denegado' => 'app/Pages/unauthorized.php',
    'inicio' => 'app/Dashboards/AdminDashboardController.php',
    'administracion/permisos' => 'app/Pages/admin-rbac-dashboard.php',
];

foreach ($expected as $route => $entry) {
    authRouteAssert(RouteRegistry::resolve($route) === $entry, "La ruta {$route} no resuelve a {$entry}.");
}

foreach ([
    'index.php'=>'app/Auth/index.php',
    'logout.php'=>'app/Http/Actions/logout.php',
    'unauthorized.php'=>'app/Pages/unauthorized.php',
    'cambiar-password-obligatorio.php'=>'app/Auth/cambiar-password-obligatorio.php',
    'solicitar-recuperacion.php'=>'app/Auth/solicitar-recuperacion.php',
    'restablecer-password.php'=>'app/Auth/restablecer-password.php',
    'index-dashboard.php'=>'app/Dashboards/AdminDashboardController.php',
] as $oldEntry=>$entry) {
    authRouteAssert(!is_file(dirname(__DIR__,2).'/'.$oldEntry), "El wrapper {$oldEntry} todavía existe.");
    authRouteAssert(RouteRegistry::resolve($oldEntry)===null, "La URL histórica {$oldEntry} todavía se despacha.");
}

$adminDashboard=file_get_contents(dirname(__DIR__,2).'/app/Dashboards/AdminDashboardController.php');
authRouteAssert(str_contains($adminDashboard,'AuthRoutes::accesoDenegado()'), 'El inicio no usa la ruta pública de acceso denegado.');
$unauthorizedPage=file_get_contents(dirname(__DIR__,2).'/app/Pages/unauthorized.php');
$unauthorizedView=file_get_contents(dirname(__DIR__,2).'/views/errors/unauthorized.php');
authRouteAssert(str_contains($unauthorizedPage,'includes/auth_module.php'), 'Acceso denegado no carga AuthRoutes.');
authRouteAssert(str_contains($unauthorizedView,'AuthRoutes::inicio()'), 'Acceso denegado todavía enlaza al wrapper del inicio.');

echo "AuthRoutesTest OK\n";
