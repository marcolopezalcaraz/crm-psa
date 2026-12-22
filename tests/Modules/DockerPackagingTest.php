<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
$errors = [];

$required = [
    'Dockerfile',
    'compose.yaml',
    '.dockerignore',
    '.env.docker.example',
    'docker/apache-vhost.conf',
    'docker/php.ini',
    'docker/entrypoint.sh',
    'docker/cron-run.sh',
    'docker/cron',
    'docs/DOCKER.md',
];
foreach ($required as $relative) {
    if (!is_file($root.'/'.$relative)) {
        $errors[] = 'Falta '.$relative.'.';
    }
}

$dockerfile = file_get_contents($root.'/Dockerfile');
$compose = file_get_contents($root.'/compose.yaml');
$vhost = file_get_contents($root.'/docker/apache-vhost.conf');
$envExample = file_get_contents($root.'/.env.docker.example');
$dockerignore = file_get_contents($root.'/.dockerignore');

if (!str_contains($dockerfile, 'FROM php:8.5-apache-bookworm')) {
    $errors[] = 'La imagen de aplicación debe usar PHP 8.5 sobre Apache Bookworm.';
}

foreach (['pdo_mysql', 'pdo_odbc', 'mbstring', 'zip', 'curl'] as $extension) {
    if (!str_contains($dockerfile, $extension)) {
        $errors[] = 'La imagen no instala '.$extension.'.';
    }
}
foreach (['app:', 'scheduler:', 'db:', 'crm_db:', 'crm_private:', 'crm_tutorials:', 'crm_logs:', 'crm_sessions:'] as $mark) {
    if (!str_contains($compose, $mark)) {
        $errors[] = 'compose.yaml no contiene '.$mark;
    }
}
foreach (['SASYF_ENABLED: ${SASYF_ENABLED:-true}', 'SASYF_EVALUATION_MODE:', 'SASYF_DSN:', 'SASYF_USER:', 'SASYF_PASS:', 'SQLANY17:', 'LD_LIBRARY_PATH:', 'ODBCINI:', 'SASYF_CLIENT_DIR', 'SASYF_ODBC_INI'] as $mark) {
    if (!str_contains($compose, $mark)) {
        $errors[] = 'compose.yaml no contiene la configuración SASYF obligatoria: '.$mark;
    }
}
if (!str_contains($vhost, 'DocumentRoot /var/www/html/public')) {
    $errors[] = 'Apache no usa public/ como DocumentRoot.';
}
foreach (['DB_PASS', 'DB_ROOT_PASS', 'SMTP_PASSWORD'] as $secretName) {
    if (preg_match('/^'.preg_quote($secretName, '/').'=(.*)$/m', $envExample, $match)) {
        $value = trim($match[1]);
        if ($value !== '' && !str_starts_with($value, 'cambiar_')) {
            $errors[] = 'El ejemplo Docker parece contener una credencial real en '.$secretName.'.';
        }
    }
}
if (str_contains(strtolower($dockerfile), 'sqlanywhere17')) {
    $errors[] = 'El cliente propietario SQL Anywhere no debe copiarse dentro de la imagen.';
}
if (preg_match('/^vendor\/?$/m', $dockerignore) === 1 || str_contains($dockerignore, 'vendor/*')) {
    $errors[] = '.dockerignore no debe excluir vendor porque contiene recursos frontend requeridos.';
}

$requiredDockerExclusions = [
    '.git',
    '.gitlab',
    'node_modules',
    'tests',
    'docs',
    'sql',
    'tools',
    'output',
];
$dockerignoreLines = array_values(array_filter(array_map(
    static fn(string $line): string => trim($line),
    preg_split('/\R/', $dockerignore) ?: []
), static fn(string $line): bool => $line !== '' && !str_starts_with($line, '#')));
foreach ($requiredDockerExclusions as $excludedPath) {
    if (!in_array($excludedPath, $dockerignoreLines, true)) {
        $errors[] = '.dockerignore debe excluir '.$excludedPath.' de la imagen de producción.';
    }
}

if ($errors !== []) {
    fwrite(STDERR, implode(PHP_EOL, $errors).PHP_EOL);
    exit(1);
}

echo "DockerPackaging: OK\n";
