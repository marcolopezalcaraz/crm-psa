<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__);
require_once $projectRoot.'/app/Http/RouteRegistry.php';

$requestPath = trim((string)(parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?? ''), '/');
if ($requestPath !== '' && basename($requestPath) === 'index.php') {
    http_response_code(404);
    echo 'Ruta no encontrada.';
    exit;
}

$route = trim((string)($_GET['route'] ?? ''), '/');
$entry = RouteRegistry::resolve($route);
$target = RouteRegistry::target($projectRoot, $route);

if ($entry === null || $target === null) {
    http_response_code(404);
    echo 'Ruta no encontrada.';
    exit;
}

unset($_GET['route']);
define('CRM_FRONT_CONTROLLER', true);
define('CRM_ROUTE', $route === '' ? 'acceso' : $route);
chdir($projectRoot);
require $target;
