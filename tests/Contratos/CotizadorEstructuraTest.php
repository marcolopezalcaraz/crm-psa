<?php

$root = dirname(__DIR__, 2);
$errores = [];

$archivos = [
    'sql/cotizador.sql',
    'app/Cotizador/CotizadorCatalog.php',
    'app/Cotizador/CotizadorRoutes.php',
    'app/Cotizador/CotizadorRepository.php',
    'app/Cotizador/CotizadorService.php',
    'app/Pages/cotizador.php',
    'app/Http/Endpoints/cotizador_clientes.php',
    'views/cotizador/index.php',
    'assets/js/cotizador.js',
    'assets/css/cotizador.css',
];
foreach ($archivos as $archivo) {
    if (!is_file($root . '/' . $archivo)) {
        $errores[] = "Falta {$archivo}";
    }
}

require_once $root . '/app/Http/RouteRegistry.php';
require_once $root . '/app/Cotizador/CotizadorCatalog.php';
require_once $root . '/app/Cotizador/CotizadorRepository.php';
require_once $root . '/app/Cotizador/CotizadorService.php';

if (RouteRegistry::resolve('cotizador') !== 'app/Pages/cotizador.php'
    || RouteRegistry::resolve('cotizador.php') !== null
    || RouteRegistry::resolve('cotizador/clientes') !== 'app/Http/Endpoints/cotizador_clientes.php') {
    $errores[] = 'El cotizador no conserva su ruta limpia.';
}

$areas = CotizadorCatalog::areas();
foreach (['Auditoría', 'Outsourcing', 'Tributarios', 'Consultoría'] as $area) {
    if (!isset($areas[$area])) {
        $errores[] = "Falta el área {$area}.";
    }
}
if (($areas['Tributarios']['servicios']['Recupero de Crédito Fiscal IVA/IRE']['modo'] ?? '') !== 'recupero') {
    $errores[] = 'Falta el cálculo especial de recupero fiscal.';
}

$reflection = new ReflectionClass(CotizadorService::class);
/** @var CotizadorService $service */
$service = $reflection->newInstanceWithoutConstructor();

$auditoria = $service->calcular([
    'area' => 'Auditoría',
    'servicio' => 'Auditoría Pequeña',
    'horas' => [
        'Junior' => 36,
        'Senior' => 30,
        'Supervisión' => 0,
        'Gerente' => 4,
        'Socio Director' => 2,
    ],
]);
if (abs($auditoria['precio_sugerido_sin_iva'] - 4176666.67) > 0.10
    || abs($auditoria['precio_final_con_iva'] - 4594333.33) > 0.10
    || abs($auditoria['margen_porcentaje'] - 25) > 0.01) {
    $errores[] = 'La cotización estándar no reproduce precio y margen de referencia.';
}
if (($areas['Auditoría']['servicios']['Auditoría Interna']['modo'] ?? '') !== 'mensual') {
    $errores[] = 'Auditoría Interna debe conservar la recurrencia mensual de referencia.';
}

$recuperoVacio = $service->calcular([
    'area' => 'Tributarios',
    'servicio' => 'Recupero de Crédito Fiscal IVA/IRE',
    'documentos' => 0,
    'productividad' => 100,
    'dias_adicionales' => 4,
    'horas' => ['Senior' => 40, 'Supervisión' => 0, 'Gerente' => 10, 'Socio Director' => 2],
]);
if (($recuperoVacio['detalle']['especial']['dias_junior'] ?? -1) !== 0
    || ($recuperoVacio['detalle']['horas']['Junior'] ?? -1) != 0
    || array_sum($recuperoVacio['detalle']['horas']) != 52) {
    $errores[] = 'El recupero sin comprobantes debe conservar cero horas Junior y 52 horas base.';
}

$recupero = $service->calcular([
    'area' => 'Tributarios',
    'servicio' => 'Recupero de Crédito Fiscal IVA/IRE',
    'documentos' => 501,
    'productividad' => 100,
    'dias_adicionales' => 4,
    'horas' => ['Senior' => 40, 'Supervisión' => 0, 'Gerente' => 10, 'Socio Director' => 2],
]);
if (($recupero['detalle']['especial']['dias_junior'] ?? 0) !== 10
    || ($recupero['detalle']['horas']['Junior'] ?? 0) != 80) {
    $errores[] = 'El recupero no calcula días y horas Junior según comprobantes.';
}

$page = file_get_contents($root . '/app/Pages/cotizador.php');
$view = file_get_contents($root . '/views/cotizador/index.php');
$js = file_get_contents($root . '/assets/js/cotizador.js');
$repository = file_get_contents($root . '/app/Cotizador/CotizadorRepository.php');
$serviceSource = file_get_contents($root . '/app/Cotizador/CotizadorService.php');
$clienteEndpoint = file_get_contents($root . '/app/Http/Endpoints/cotizador_clientes.php');
if (!str_contains($page, '$auth->isAdmin()') || !str_contains($page, 'validateCSRFToken')) {
    $errores[] = 'El cotizador no protege acceso o guardado.';
}
if (str_contains($page, '$repo->clientesActivos()') || !str_contains($page, '$repo->administradoresActivos()')) {
    $errores[] = 'El cotizador carga innecesariamente todos los clientes o no carga los administradores.';
}
foreach (['entidadCotizableExiste', 'administradorActivoExiste'] as $metodo) {
    if (!str_contains($repository, $metodo) || !str_contains($serviceSource, $metodo)) {
        $errores[] = "Falta validar el catálogo mediante {$metodo}.";
    }
}
foreach (['precioFinalConIva', 'cotizadorRecupero', 'Histórico reciente', 'btn-ver-cotizacion', 'btn-exportar-cotizacion-pdf', 'cotizacionDetalleModal', 'cotizadorHistorico', 'pdfmake.min.js', 'vfs_fonts.js'] as $marca) {
    if (!str_contains($view, $marca)) {
        $errores[] = "La vista no contiene {$marca}.";
    }
}
if (str_contains($view, 'exportarCotizacion') || str_contains($js, 'exportarCotizacion')) {
    $errores[] = 'El cotizador todavía conserva la exportación obsoleta a TXT.';
}
foreach (['name="cliente"', 'cotClienteSeleccionado', 'cotizadorClienteBuscadorModal', 'cotClienteModalBusqueda', 'name="responsable"', '— Sin responsable —'] as $marca) {
    if (!str_contains($view, $marca)) {
        $errores[] = "La vista no contiene el selector {$marca}.";
    }
}
foreach (['name="cliente_tipo"', 'Cliente potencial', 'buscarEntidadesCotizables'] as $marca) {
    if (!str_contains($view.$js.$repository.$clienteEndpoint, $marca)) {
        $errores[] = "El buscador no distingue {$marca}.";
    }
}
if (str_contains($view, 'foreach ($clientes as $cliente)') || !str_contains($js, "fetch('cotizador/clientes?search='")) {
    $errores[] = 'El cotizador conserva el desplegable completo o no incluye el buscador con lupa.';
}
if (!str_contains($clienteEndpoint, 'mb_strlen($busqueda) < 2') || !str_contains($repository, 'LIMIT ?')) {
    $errores[] = 'La búsqueda de clientes no exige texto mínimo o no limita resultados.';
}
if (!str_contains($js, 'calculateStandard') || !str_contains($js, 'calculateRecovery') || !str_contains($js, 'showQuoteDetail')) {
    $errores[] = 'El navegador no contiene ambos motores de cálculo.';
}
if (!str_contains($js, 'function exportQuotePdf') || !str_contains($js, 'pdfMake.createPdf') || !str_contains($js, ".download((row.numero")) {
    $errores[] = 'El histórico no conserva la exportación PDF del detalle de cotización.';
}

if ($errores) {
    fwrite(STDERR, implode(PHP_EOL, $errores) . PHP_EOL);
    exit(1);
}

echo "CotizadorEstructura: OK\n";
