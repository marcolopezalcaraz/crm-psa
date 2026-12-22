<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
$errors = [];
$package = json_decode((string) file_get_contents($root . '/package.json'), true);
$lock = json_decode((string) file_get_contents($root . '/package-lock.json'), true);
$assetPath = $root . '/assets/lib/chartjs/chart.umd.min.js';

if (($package['dependencies']['chart.js'] ?? '') !== '4.6.1') {
    $errors[] = 'package.json no fija Chart.js 4.6.1.';
}
if (($lock['packages']['node_modules/chart.js']['version'] ?? '') !== '4.6.1') {
    $errors[] = 'package-lock.json no bloquea Chart.js 4.6.1.';
}
if (!is_file($assetPath) || !str_contains((string) file_get_contents($assetPath), 'Chart.js v4.6.1')) {
    $errors[] = 'Falta la distribución UMD local y versionada de Chart.js 4.6.1.';
}

$loaders = [
    $root . '/components/scripts.php',
    $root . '/components/scripts-simple.php',
    $root . '/views/dashboards/admin.php',
    $root . '/views/actividades/admin_agente_dashboard.php',
];
foreach ($loaders as $loader) {
    $source = (string) file_get_contents($loader);
    if (!str_contains($source, 'assets/lib/chartjs/chart.umd.min.js')) {
        $errors[] = basename($loader) . ' no carga el paquete UMD actualizado.';
    }
    if (str_contains($source, 'vendor/chart.js/Chart.min.js')) {
        $errors[] = basename($loader) . ' todavía carga Chart.js 2.x.';
    }
}

foreach ([$root . '/views/dashboards/admin.php', $root . '/views/actividades/admin_agente_dashboard.php'] as $standaloneView) {
    if (!str_contains((string) file_get_contents($standaloneView), 'assets/js/common-charts.js')) {
        $errors[] = basename($standaloneView) . ' no aplica la configuración visual compartida.';
    }
}

$legacyPatterns = [
    'Chart.defaults.global',
    'cutoutPercentage',
    'lineTension',
    'yAxes',
    'xAxes',
];
foreach (glob($root . '/assets/js/*.js') ?: [] as $script) {
    $source = (string) file_get_contents($script);
    if (!str_contains($source, 'Chart')) {
        continue;
    }
    foreach ($legacyPatterns as $pattern) {
        if (str_contains($source, $pattern)) {
            $errors[] = basename($script) . " conserva sintaxis incompatible: {$pattern}.";
        }
    }
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, array_unique($errors)) . PHP_EOL);
    exit(1);
}

echo "Chart.js 4 migration: OK\n";
