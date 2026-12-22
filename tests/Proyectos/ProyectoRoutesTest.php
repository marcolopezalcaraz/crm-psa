<?php

require_once dirname(__DIR__, 2).'/app/Proyectos/ProyectoRoutes.php';
require_once dirname(__DIR__, 2).'/app/Http/RouteRegistry.php';

function proyectoAssert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

proyectoAssert(ProyectoRoutes::index() === '/proyectos', 'Debe utilizarse la ruta limpia.');
proyectoAssert(
    ProyectoRoutes::ver(['id' => 7, 'mensaje' => 'ok']) === '/proyectos/ver?id=7&mensaje=ok',
    'La ruta limpia debe conservar parámetros.'
);

$expected = [
    'proyectos' => 'app/Pages/pm-dashboard.php',
    'proyectos/nuevo' => 'app/Pages/pm-proyecto-crear.php',
    'proyectos/editar' => 'app/Pages/pm-proyecto-editar.php',
    'proyectos/ver' => 'app/Pages/pm-proyecto-ver.php',
    'proyectos/archivar' => 'app/Http/Actions/pm-proyecto-eliminar.php',
    'proyectos/tablero' => 'app/Pages/pm-tablero.php',
    'proyectos/mis-tareas' => 'app/Pages/pm-mis-tareas.php',
    'proyectos/tareas/editar' => 'app/Pages/pm-tarea-editar.php',
    'proyectos/tareas/eliminar' => 'app/Http/Actions/pm-tarea-eliminar.php',
    'proyectos/tareas/estado' => 'app/Http/Actions/pm-api-tarea-estado.php',
];

foreach ($expected as $route => $entry) {
    proyectoAssert(RouteRegistry::resolve($route) === $entry, "La ruta {$route} no resuelve correctamente.");
}

foreach ([
    'pm-dashboard.php'=>'app/Pages/pm-dashboard.php',
    'pm-mis-tareas.php'=>'app/Pages/pm-mis-tareas.php',
    'pm-proyecto-crear.php'=>'app/Pages/pm-proyecto-crear.php',
    'pm-proyecto-editar.php'=>'app/Pages/pm-proyecto-editar.php',
    'pm-proyecto-eliminar.php'=>'app/Http/Actions/pm-proyecto-eliminar.php',
    'pm-proyecto-ver.php'=>'app/Pages/pm-proyecto-ver.php',
    'pm-tablero.php'=>'app/Pages/pm-tablero.php',
    'pm-tarea-editar.php'=>'app/Pages/pm-tarea-editar.php',
    'pm-tarea-eliminar.php'=>'app/Http/Actions/pm-tarea-eliminar.php',
    'pm-api-tarea-estado.php'=>'app/Http/Actions/pm-api-tarea-estado.php',
] as $oldEntry=>$entry) {
    proyectoAssert(!is_file(dirname(__DIR__,2).'/'.$oldEntry), "El wrapper {$oldEntry} todavía existe.");
    proyectoAssert(RouteRegistry::resolve($oldEntry)===null, "La URL histórica {$oldEntry} todavía se despacha.");
}

$dashboardJs = file_get_contents(dirname(__DIR__, 2).'/assets/js/proyectos-dashboard.js');
proyectoAssert(str_contains($dashboardJs, "dom: 'lfrtip'"), 'La tabla de proyectos no debe reservar espacio para exportaciones.');
proyectoAssert(str_contains($dashboardJs, 'buttons: []'), 'La tabla de proyectos debe mantener desactivados los botones de exportación.');

$misTareasJs = file_get_contents(dirname(__DIR__, 2).'/assets/js/proyectos-mis-tareas.js');
proyectoAssert(str_contains($misTareasJs, "dom: 'lfrtip'"), 'La tabla Mis tareas no debe reservar espacio para exportaciones.');
proyectoAssert(str_contains($misTareasJs, 'buttons: []'), 'La tabla Mis tareas debe mantener desactivados los botones de exportación.');

echo "ProyectoRoutesTest OK\n";
