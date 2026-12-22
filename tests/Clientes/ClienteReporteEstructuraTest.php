<?php
$root = dirname(__DIR__, 2);
$errores = [];

require_once $root.'/app/Http/RouteRegistry.php';
require_once $root.'/app/Clientes/ClienteRoutes.php';

foreach ([
    'reportes/clientes' => 'app/Http/Actions/reporte-clientes.php',
    'clientes/reporte/detalle' => 'app/Http/Endpoints/get_cliente_detalle.php',
    'reportes/contratos' => 'app/Http/Actions/contratos-estadisticas.php',
] as $ruta => $entrada) {
    if (RouteRegistry::resolve($ruta) !== $entrada) {
        $errores[] = "Falta la ruta limpia {$ruta}";
    }
}

$vista = file_get_contents($root.'/views/reportes/clientes.php');
if (!str_contains($vista, "components/head.php")) {
    $errores[] = 'El reporte de clientes no usa el encabezado compartido';
}
if (str_contains($vista, '<script src="https://cdn.datatables.net')) {
    $errores[] = 'El reporte de clientes todavía duplica las librerías de DataTables';
}
if (str_contains($vista, 'href="reporte-clientes.php"')) {
    $errores[] = 'El reporte conserva enlaces directos a la entrada PHP';
}

$javascript = file_get_contents($root.'/assets/js/clientes-reporte.js');
if (!str_contains($javascript, 'datos.detalleUrl')) {
    $errores[] = 'El detalle del reporte no consume la ruta entregada por el servidor';
}

$action = file_get_contents($root.'/app/Http/Actions/reporte-clientes.php');
foreach (['$include_datatables = true', '$include_charts = true'] as $configuracion) {
    if (!str_contains($action, $configuracion)) {
        $errores[] = "Falta configurar {$configuracion} en el reporte";
    }
}

if ($errores) {
    fwrite(STDERR, implode(PHP_EOL, $errores).PHP_EOL);
    exit(1);
}

echo "ClienteReporteEstructura: OK\n";
