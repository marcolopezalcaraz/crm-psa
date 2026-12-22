<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$root = dirname(__DIR__, 2);
require_once $root.'/includes/db.php';
require_once $root.'/app/Storage/StorageManager.php';

$execute = in_array('--execute', $argv, true);
$purge = in_array('--purge-legacy', $argv, true);
if ($purge && !$execute) {
    fwrite(STDERR, "--purge-legacy requiere --execute.\n");
    exit(2);
}

$storage = StorageManager::forProject($root);
$operations = [];
$missing = [];
$registeredSources = [];

$resolveLegacy = static function (array $candidates) use ($root): ?string {
    foreach ($candidates as $candidate) {
        if ($candidate === null || trim((string)$candidate) === '') continue;
        $candidate = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, (string)$candidate);
        if (!preg_match('#^(?:[A-Za-z]:\\\\|'.preg_quote(DIRECTORY_SEPARATOR, '#').')#', $candidate)) {
            $candidate = $root.DIRECTORY_SEPARATOR.ltrim($candidate, DIRECTORY_SEPARATOR);
        }
        $real = realpath($candidate);
        if ($real !== false && is_file($real)) return $real;
    }
    return null;
};

$targetFor = static function (string $source, string $directory) use ($storage): string {
    $extension = strtolower((string)pathinfo($source, PATHINFO_EXTENSION));
    $extension = preg_match('/^[a-z0-9]{1,8}$/', $extension) ? '.'.$extension : '';
    return trim($directory, '/').'/'.substr(hash_file('sha256', $source), 0, 40).$extension;
};

$add = static function (string $kind, int $recordId, ?string $source, string $target, ?callable $update = null) use (&$operations, &$missing, &$registeredSources): void {
    if ($source === null) { $missing[] = [$kind, $recordId]; return; }
    $sourceKey = strtolower(str_replace('\\', '/', $source));
    if (isset($registeredSources[$sourceKey])) return;
    $registeredSources[$sourceKey] = true;
    $operations[] = compact('kind', 'recordId', 'source', 'target', 'update');
};

$addRecoveredFiles = static function (string $pattern, string $kind, string $targetDirectory) use ($add, $targetFor): void {
    foreach (glob($pattern) ?: [] as $source) {
        if (!is_file($source) || str_starts_with(basename($source), '.')) continue;
        $add($kind, 0, realpath($source) ?: null, $targetFor($source, $targetDirectory));
    }
};

if ($pdo->query("SHOW TABLES LIKE 'documentos_oportunidades'")->fetchColumn()) {
    foreach ($pdo->query('SELECT id,oportunidad_id,nombre_archivo,ruta_archivo FROM documentos_oportunidades ORDER BY id')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $source = $resolveLegacy([
            $row['ruta_archivo'] ?? null,
            'storage/documentos_oportunidades/'.($row['nombre_archivo'] ?? ''),
            'documentos_oportunidades/'.($row['nombre_archivo'] ?? ''),
        ]);
        if ($source && str_contains(str_replace('\\','/',$source), '/storage/private/oportunidades/')) continue;
        $target = $source ? $targetFor($source, 'storage/private/oportunidades/'.(int)$row['oportunidad_id']) : '';
        $add('oportunidad', (int)$row['id'], $source, $target, static function (PDO $pdo, string $relative) use ($row): void {
            $stmt=$pdo->prepare('UPDATE documentos_oportunidades SET ruta_archivo=?,nombre_archivo=? WHERE id=?');
            $stmt->execute([$relative,basename($relative),(int)$row['id']]);
        });
    }
}

if ($pdo->query("SHOW TABLES LIKE 'contratos'")->fetchColumn()) {
    foreach ($pdo->query("SELECT id,archivo_pdf FROM contratos WHERE archivo_pdf IS NOT NULL AND archivo_pdf<>'' ORDER BY id")->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $source = $resolveLegacy([$row['archivo_pdf'], 'contratos_files/'.basename((string)$row['archivo_pdf'])]);
        if ($source && str_contains(str_replace('\\','/',$source), '/storage/private/contratos/')) continue;
        $target = $source ? $targetFor($source, 'storage/private/contratos/'.(int)$row['id']) : '';
        $add('contrato', (int)$row['id'], $source, $target, static function (PDO $pdo, string $relative) use ($row): void {
            $stmt=$pdo->prepare('UPDATE contratos SET archivo_pdf=? WHERE id=?');
            $stmt->execute([$relative,(int)$row['id']]);
        });
    }
}

foreach (glob($root.'/storage/profile-images/user-*.image') ?: [] as $source) {
    if (!preg_match('/user-(\d+)\.image$/', str_replace('\\','/',$source), $match)) continue;
    $add('perfil', (int)$match[1], realpath($source) ?: null, 'storage/private/usuarios/'.(int)$match[1].'/perfil.image');
}
foreach (glob($root.'/storage/tutoriales/videos/*') ?: [] as $source) {
    if (!is_file($source) || basename($source)[0] === '.') continue;
    $add('tutorial', 0, realpath($source) ?: null, 'storage/media/tutoriales/'.basename($source));
}
foreach (glob($root.'/auditoria_documentos/*') ?: [] as $source) {
    if (!is_file($source) || basename($source)[0] === '.') continue;
    $add('auditoria', 0, realpath($source) ?: null, $targetFor($source, 'storage/private/auditorias/legacy'));
}

// Los archivos sin referencia también se conservan. Se trasladan a una zona
// canónica de recuperación para poder retirar por completo las carpetas viejas.
$addRecoveredFiles($root.'/documentos_oportunidades/*', 'recuperado-oportunidad', 'storage/private/recuperados/oportunidades');
$addRecoveredFiles($root.'/storage/documentos_oportunidades/*', 'recuperado-oportunidad', 'storage/private/recuperados/oportunidades');
$addRecoveredFiles($root.'/contratos_files/*', 'recuperado-contrato', 'storage/private/recuperados/contratos');

printf("Modo: %s\nArchivos a migrar: %d\nReferencias sin archivo: %d\n", $execute ? 'EXECUTE' : 'DRY-RUN', count($operations), count($missing));
foreach ($missing as [$kind,$id]) printf("FALTA %-12s id=%d\n", $kind, $id);
foreach ($operations as $operation) printf("%-12s %s -> %s\n", strtoupper($operation['kind']), substr($operation['source'], strlen($root)+1), $operation['target']);
if (!$execute) {
    echo "\nNo se modificó ningún archivo ni registro. Use --execute después de revisar el resultado.\n";
    exit($missing ? 1 : 0);
}
if ($missing) {
    fwrite(STDERR, "Migración detenida: existen referencias sin archivo.\n");
    exit(1);
}

$copied = [];
foreach ($operations as $index => $operation) {
    $destination = $storage->absolute($operation['target']);
    $storage->ensureDirectory(dirname(str_replace('\\','/',$operation['target'])));
    if (!is_file($destination) && !copy($operation['source'], $destination)) throw new RuntimeException('No se pudo copiar '.$operation['source']);
    if (hash_file('sha256', $operation['source']) !== hash_file('sha256', $destination)) throw new RuntimeException('Hash diferente para '.$operation['source']);
    @chmod($destination, 0640);
    $copied[$index] = $destination;
}

$pdo->beginTransaction();
try {
    foreach ($operations as $operation) if ($operation['update']) ($operation['update'])($pdo, $operation['target']);
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}

echo "Copias verificadas y rutas de base actualizadas.\n";
if (!$purge) {
    echo "Los originales siguen presentes. Ejecute nuevamente con --execute --purge-legacy tras validar la aplicación.\n";
    exit;
}

foreach ($operations as $operation) {
    $source = realpath($operation['source']);
    $target = realpath($storage->absolute($operation['target']));
    if ($source && $target && $source !== $target && hash_file('sha256',$source) === hash_file('sha256',$target)) {
        @chmod($source, 0660);
        if (!unlink($source) && is_file($source)) {
            throw new RuntimeException('No se pudo retirar el original verificado: '.$source);
        }
    }
}
$legacyDirectories = [
    'documentos_oportunidades', 'contratos_files', 'auditoria_documentos',
    'storage/documentos_oportunidades', 'storage/profile-images', 'storage/tutoriales/videos', 'storage/tutoriales',
];
foreach ($legacyDirectories as $relative) {
    $directory=$root.'/'.str_replace('/',DIRECTORY_SEPARATOR,$relative);
    if (!is_dir($directory)) continue;
    foreach (['.htaccess','.gitkeep'] as $control) if (is_file($directory.DIRECTORY_SEPARATOR.$control)) @unlink($directory.DIRECTORY_SEPARATOR.$control);
    if (!@rmdir($directory) && is_dir($directory)) {
        throw new RuntimeException('La carpeta histórica no quedó vacía: '.$relative);
    }
}
echo "Carpetas históricas retiradas.\n";
