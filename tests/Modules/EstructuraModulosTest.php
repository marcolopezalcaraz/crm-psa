<?php

$root = dirname(__DIR__, 2);
require_once $root.'/app/Http/RouteRegistry.php';
$errors = [];
$modules = [
    'seguimiento' => ['seguimiento-dashboard' => 'seguimientos', 'seguimiento-agregar' => 'seguimientos/nuevo', 'seguimiento-editar' => 'seguimientos/editar', 'seguimiento-ver' => 'seguimientos/ver'],
    'contactos' => ['contactos-dashboard' => 'contactos', 'contactos-agregar' => 'contactos/nuevo', 'contactos-editar' => 'contactos/editar'],
    'conversiones' => ['conversiones-dashboard' => 'conversiones'],
];

foreach ($modules as $module => $pages) {
    foreach ($pages as $page => $route) {
        $controller = RouteRegistry::target($root, $route);
        $view = $root.'/views/'.$module.'/'.$page.'.php';
        if (!is_file($controller) || !is_file($view)) {
            $errors[] = "Falta estructura para {$page}";
            continue;
        }
        $controllerSource = file_get_contents($controller);
        if (str_contains($controllerSource, '<!DOCTYPE') || str_contains($controllerSource, '<body')) {
            $errors[] = "{$page} todav&iacute;a mezcla controlador y vista";
        }
        $viewSource = file_get_contents($view);
        if (preg_match('/\$pdo\s*->|->prepare\s*\(|->query\s*\(/', $viewSource)) {
            $errors[] = "{$page} contiene acceso a BD dentro de la vista";
        }
    }
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors).PHP_EOL);
    exit(1);
}

echo "EstructuraModulos: OK\n";
