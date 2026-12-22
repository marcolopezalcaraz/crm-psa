<?php

require __DIR__ . '/../../includes/rbac_config.php';
require_once __DIR__ . '/../../app/Prospectos/ProspectoRoutes.php';

$casos = [
    'get_prospecto_detalle' => 'prospectos.view',
    'get_servicios_prospecto' => 'prospectos.view',
];
foreach ($casos as $accion => $permiso) {
    if (!in_array($permiso, getActionPermissions($accion), true)) {
        throw new RuntimeException("El endpoint {$accion} no exige {$permiso}.");
    }
}

if (!is_file(__DIR__ . '/../../views/prospectos/_detalle_modal.php')) {
    throw new RuntimeException('Falta la vista parcial del detalle AJAX.');
}
if (ProspectoRoutes::dashboard() !== '/prospectos') {
    throw new RuntimeException('Prospectos no utiliza la ruta limpia.');
}

require_once __DIR__ . '/../../app/Http/RouteRegistry.php';
foreach (['prospectos'=>'clientes-potenciales-dashboard.php','prospectos/nuevo'=>'clientes-potenciales-agregar.php','prospectos/editar'=>'clientes-potenciales-editar.php','prospectos/ver'=>'clientes-potenciales-ver.php','prospectos/eliminar'=>'clientes-potenciales-eliminar.php'] as $route=>$action) {
    if (RouteRegistry::resolve($route) !== 'app/Http/Actions/'.$action) throw new RuntimeException("La ruta {$route} todavía no despacha directamente a app/.");
}

echo "ProspectoEndpoints: OK\n";
