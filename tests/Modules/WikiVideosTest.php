<?php

$root = dirname(__DIR__, 2);
require_once $root.'/app/Http/RouteRegistry.php';
require_once $root.'/app/Wiki/VideoCatalog.php';

$expectedRoutes = [
    'wiki' => 'app/Pages/wiki-faq.php',
    'wiki/video' => 'app/Pages/tutorial-ver.php',
    'wiki/video/stream' => 'app/Http/Actions/tutorial-video.php',
];
foreach ($expectedRoutes as $route => $target) {
    assert(RouteRegistry::resolve($route) === $target, "Ruta inválida: {$route}");
}
foreach(['wiki-faq.php','tutorial-ver.php','tutorial-video.php']as$oldEntry){assert(!is_file($root.'/'.$oldEntry),"El wrapper {$oldEntry} todavía existe");assert(RouteRegistry::resolve($oldEntry)===null,"La URL histórica {$oldEntry} todavía se despacha");}

$catalog = VideoCatalog::all($root);
assert(count($catalog) >= 1, 'La videoteca debe tener al menos una entrada configurada');
foreach ($catalog as $video) {
    assert(preg_match('/^[a-z0-9-]+$/', $video['id']) === 1, 'El identificador de video no es seguro');
    assert(preg_match('/^[a-z0-9-]+\.mp4$/', $video['archivo']) === 1, 'El nombre de video no es seguro');
}

$wiki = file_get_contents($root.'/app/Pages/wiki-faq.php');
$viewer = file_get_contents($root.'/app/Pages/tutorial-ver.php');
$stream = file_get_contents($root.'/app/Http/Actions/tutorial-video.php');
$sidebar = file_get_contents($root.'/views/navigation/sidebar/sidebar.php');
$userSidebar = file_get_contents($root.'/views/navigation/sidebar/_usuario.php');
$sidebarCss = file_get_contents($root.'/assets/css/sidebar.css');
assert(!str_contains($wiki, '.md'), 'La Wiki todavía referencia tutoriales Markdown');
assert(!str_contains($viewer, 'MarkdownSimple'), 'El visor todavía depende del conversor Markdown');
assert(str_contains($viewer, '<video'), 'El visor no contiene un reproductor de video');
foreach ([$wiki, $viewer, $stream] as $entry) {
    assert(str_contains($entry, "includes/db.php"), 'Una entrada de la videoteca inicializa AuthMiddleware sin conexión a datos');
}
assert(str_contains($sidebar, 'WikiRoutes::index()'), 'Tutoriales no está en el sidebar común de los tres roles');
assert(!str_contains($userSidebar, 'WikiRoutes::index()'), 'El usuario conserva una entrada duplicada de Tutoriales');
assert(str_contains($sidebarCss, '.sidebar-role-admin > .sidebar-section-wiki { order: 80; }'), 'Tutoriales no aparece después de Portal Virtual para admin');
assert(is_dir($root.'/storage/media/tutoriales'), 'Falta el almacenamiento canónico de videos');

echo "WikiVideosTest OK\n";
