<?php

$root = dirname(__DIR__, 2);
$scriptPath = $root.'/assets/js/scroll-to-top.js';
assert(is_file($scriptPath), 'Falta el controlador global del botón volver arriba');

$script = file_get_contents($scriptPath);
$head = file_get_contents($root.'/components/head.php');

assert(str_contains($script, "closest('.scroll-to-top')"), 'El controlador debe funcionar con clics sobre el icono o el enlace');
assert(str_contains($script, 'window.scrollTo'), 'El botón debe desplazar directamente al inicio');
assert(str_contains($script, 'event.stopImmediatePropagation()'), 'Debe evitar el controlador heredado que depende de #page-top');
assert(str_contains($script, "behavior: reducirMovimiento ? 'auto' : 'smooth'"), 'Debe respetar la preferencia de movimiento reducido');
assert(str_contains($head, 'assets/js/scroll-to-top.js?v='), 'El controlador debe cargarse globalmente y evitar caché obsoleta');

echo "ScrollToTopTest OK\n";
