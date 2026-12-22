<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$packageContents = file_get_contents($root.'/package.json');
assert(is_string($packageContents));

$package = json_decode($packageContents, true, 512, JSON_THROW_ON_ERROR);

assert($package['title'] === 'Plataforma de Gestión Comercial, Contractual y Operativa');
assert($package['name'] === 'russell-bedford-paraguay-plataforma-gestion');
assert($package['version'] === '1.5.2');
assert($package['private'] === true);
assert($package['repository']['url'] === 'https://github.com/marcolopezalcaraz/crm-psa.git');
assert(!str_contains($package['description'], 'SB Admin'));

$expectedDependencies = [
    'datatables.net' => '1.13.11',
    'datatables.net-bs4' => '1.13.11',
    'datatables.net-buttons' => '2.4.3',
    'datatables.net-buttons-bs4' => '2.4.3',
    'jszip' => '3.10.1',
    'pdfmake' => '0.1.72',
];
foreach ($expectedDependencies as $dependency => $version) {
    assert(
        ($package['dependencies'][$dependency] ?? null) === $version,
        'Versión incoherente para '.$dependency
    );
}

$dataTables = file_get_contents($root.'/assets/lib/datatables/js/jquery.dataTables.min.js');
$pdfMake = file_get_contents($root.'/assets/lib/pdfmake/pdfmake.min.js');
assert(is_string($dataTables) && str_contains($dataTables, 'DataTables 1.13.11'));
assert(is_string($pdfMake) && str_contains($pdfMake, 'pdfmake v0.1.72'));

$notificationFiles = [
    'includes/oportunidades_notificaciones_helper.php',
    'includes/contratos_asignaciones_notificaciones_helper.php',
    'app/Operations/enviar_actividades_email.php',
];
foreach ($notificationFiles as $notificationFile) {
    $contents = file_get_contents($root.'/'.$notificationFile);
    assert(is_string($contents));
    assert(!str_contains($contents, 'CRM Russell Bedford'));
}
$corporateEmailLayout = file_get_contents($root.'/resources/emails/layouts/corporate.php');
assert(is_string($corporateEmailLayout));
assert(str_contains($corporateEmailLayout, 'Plataforma de Gestión Comercial, Contractual y Operativa'));

echo "PackageMetadata: OK\n";
