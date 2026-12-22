<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
$files = [
    'includes/config.php',
    'includes/email_service.php',
];

foreach ($files as $relative) {
    $source = file_get_contents($root.'/'.$relative);
    if ($source === false) {
        fwrite(STDERR, "No se pudo leer {$relative}.\n");
        exit(1);
    }
    if (preg_match('/\?>\s*$/', $source) === 1) {
        fwrite(STDERR, "{$relative} no debe cerrar PHP porque puede enviar salida antes de las cabeceras.\n");
        exit(1);
    }
}

echo "ConfigNoPrematureOutput: OK\n";
