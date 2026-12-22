<?php

$root = dirname(__DIR__, 2);
$errors = [];

$license = file_get_contents($root.'/LICENSE');
$readme = file_get_contents($root.'/README.md');
$copyright = file_get_contents($root.'/COPYRIGHT.md');
$composer = json_decode(file_get_contents($root.'/composer.json'), true);
$package = json_decode(file_get_contents($root.'/package.json'), true);
$routes = file_get_contents($root.'/app/Http/RouteRegistry.php');
$footer = file_get_contents($root.'/components/footer.php');
$licensePage = file_get_contents($root.'/app/Pages/licencia.php');
$licenseView = file_get_contents($root.'/views/legal/licencia.php');

if (!str_contains($license, 'GNU AFFERO GENERAL PUBLIC LICENSE') || !str_contains($license, 'Version 3, 19 November 2007')) {
    $errors[] = 'LICENSE no contiene el texto oficial de GNU AGPLv3.';
}
foreach ([$readme, $copyright] as $notice) {
    if (!str_contains($notice, 'Marco Lopez') || !str_contains($notice, '80055013-7')) {
        $errors[] = 'Falta la autoría o la cotitularidad con el RUC correcto.';
        break;
    }
}
if (!str_contains($footer, 'Marco Lopez') || !str_contains($footer, 'Russell Bedford Paraguay')) {
    $errors[] = 'Falta la atribución resumida en el pie de página.';
}
if (str_contains($footer, '80055013-7')) {
    $errors[] = 'El pie de página no debe mostrar el RUC.';
}
if (($composer['license'] ?? '') !== 'AGPL-3.0-only' || ($package['license'] ?? '') !== 'AGPL-3.0-only') {
    $errors[] = 'Los manifiestos no declaran AGPL-3.0-only.';
}
foreach (['THIRD_PARTY_NOTICES.md', 'app/Pages/licencia.php', 'app/Pages/licencia-texto.php', 'views/legal/licencia.php'] as $file) {
    if (!is_file($root.'/'.$file)) {
        $errors[] = "Falta {$file}.";
    }
}
if (!str_contains($routes, "'licencia' =>") || !str_contains($routes, "'licencia/texto' =>")) {
    $errors[] = 'Faltan las rutas visibles de licencia.';
}
if (!str_contains($licensePage, 'https://github.com/marcolopezalcaraz/crm-psa')
    || !str_contains($licenseView, '$source_access_url')
    || !str_contains($licenseView, 'target="_blank"')) {
    $errors[] = 'Solicitar acceso no redirige al GitLab configurado.';
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors).PHP_EOL);
    exit(1);
}

echo "LicenseComplianceTest OK\n";
