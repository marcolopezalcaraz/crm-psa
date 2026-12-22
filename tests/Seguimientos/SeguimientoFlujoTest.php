<?php

require_once __DIR__.'/../../includes/db.php';
require_once __DIR__.'/../../includes/seguimientos_module.php';
require_once __DIR__.'/../../app/Http/RouteRegistry.php';

foreach ([
    'seguimientos' => 'app/Http/Actions/seguimiento-dashboard.php',
    'seguimientos/nuevo' => 'app/Http/Actions/seguimiento-agregar.php',
    'seguimientos/editar' => 'app/Http/Actions/seguimiento-editar.php',
    'seguimientos/ver' => 'app/Http/Actions/seguimiento-ver.php',
    'seguimientos/eliminar' => 'app/Http/Actions/seguimiento-eliminar.php',
    'seguimientos/guardar' => 'app/Http/Actions/seguimiento_insertar.php',
    'seguimientos/actualizar' => 'app/Http/Actions/seguimiento_actualizar.php',
] as $route => $target) {
    if (RouteRegistry::resolve($route) !== $target) {
        throw new RuntimeException("La ruta {$route} no despacha directamente a {$target}");
    }
}

foreach (['seguimiento-dashboard.php','seguimiento-agregar.php','seguimiento-editar.php','seguimiento-eliminar.php','seguimiento-ver.php','seguimiento_insertar.php','seguimiento_actualizar.php'] as $oldEntry) {
    if(is_file(dirname(__DIR__,2).'/'.$oldEntry)||RouteRegistry::resolve($oldEntry)!==null)throw new RuntimeException("La URL histórica {$oldEntry} no fue retirada");
}
foreach (['seguimiento-dashboard.php','seguimiento-agregar.php','seguimiento-editar.php','seguimiento-eliminar.php','seguimiento-ver.php','seguimiento_insertar.php','seguimiento_actualizar.php'] as $action) {
    $source=file_get_contents(dirname(__DIR__,2).'/app/Http/Actions/'.$action);
    if(str_contains($source,"Location: unauthorized.php")||str_contains($source,"Location: seguimiento-dashboard.php"))throw new RuntimeException("{$action} conserva una redirección relativa");
}

$clienteId = (int)$pdo->query("SELECT id FROM clientes WHERE estado='Activo' ORDER BY id LIMIT 1")->fetchColumn();
$responsableId = (int)$pdo->query("SELECT id FROM users WHERE activo=1 AND rol IN ('admin','agente') ORDER BY id LIMIT 1")->fetchColumn();
if (!$clienteId || !$responsableId) {
    echo "SeguimientoFlujo: OMITIDO (sin cat&aacute;logos)\n";
    exit;
}

$pdo->beginTransaction();
try {
    $service = seguimientos_service($pdo);
    $base = [
        'cliente_id' => $clienteId,
        'responsable_id' => $responsableId,
        'fecha_seguimiento' => date('Y-m-d'),
        'fecha_proximo_seguimiento' => date('Y-m-d', strtotime('+7 days')),
        'tipo_seguimiento' => 'Llamada',
        'asunto' => 'Prueba de flujo comercial',
        'descripcion' => 'Registro temporal de prueba',
    ];
    $id = $service->crear($base + ['estado' => 'Completado', 'resultado' => 'Positivo']);
    $creado = seguimientos_repository($pdo)->buscar($id);
    if (($creado['estado'] ?? '') !== 'Pendiente' || ($creado['resultado'] ?? '') !== 'Pendiente') {
        throw new RuntimeException('El alta no inicia como pendiente.');
    }

    try {
        $service->actualizar($id, $base + ['estado' => 'Completado', 'resultado' => 'Positivo']);
        throw new RuntimeException('Permiti&oacute; completar sin acci&oacute;n realizada.');
    } catch (InvalidArgumentException) {
    }

    $service->actualizar($id, $base + ['estado' => 'Completado', 'resultado' => 'Positivo', 'acciones_realizadas' => 'Se realiz&oacute; la llamada.']);
    foreach (['actualizar', 'eliminar'] as $accion) {
        try {
            if ($accion === 'actualizar') {
                $service->actualizar($id, $base + ['estado' => 'Pendiente']);
            } else {
                $service->eliminar($id);
            }
            throw new RuntimeException("Permiti&oacute; {$accion} un seguimiento cerrado.");
        } catch (InvalidArgumentException) {
        }
    }

    echo "SeguimientoFlujo: OK\n";
} finally {
    $pdo->rollBack();
}
