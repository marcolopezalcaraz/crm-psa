<?php

$root = dirname(__DIR__, 2);
$scriptPath = $root.'/assets/js/sidebar-menu-dismiss.js';
assert(is_file($scriptPath), 'Falta el controlador de cierre de submenús');

$script = file_get_contents($scriptPath);
$head = file_get_contents($root.'/components/head.php');

assert(str_contains($script, "sidebar.querySelectorAll('.collapse.show')"), 'Debe detectar los submenús abiertos');
assert(str_contains($script, 'normalizarPanelPrincipal()'), 'Debe impedir que dos grupos principales queden abiertos al cargar una ruta');
assert(str_contains($script, "panel.parentElement.classList.contains('active')"), 'Debe conservar el grupo activo cuando normaliza paneles abiertos');
assert(str_contains($script, '!sidebar.contains(event.target)'), 'El clic fuera del sidebar debe cerrar los submenús');
assert(str_contains($script, "event.key !== 'Escape'"), 'Escape debe cerrar los submenús');
assert(str_contains($script, "$(panel).collapse('hide')"), 'Debe utilizar el ciclo de vida de Bootstrap Collapse');
assert(str_contains($script, 'foco.focus()'), 'Escape debe devolver el foco al control que abrió el menú');
assert(str_contains($head, 'assets/js/sidebar-menu-dismiss.js?v='), 'El controlador debe cargarse globalmente y evitar caché obsoleta');

echo "SidebarMenuDismissTest OK\n";
