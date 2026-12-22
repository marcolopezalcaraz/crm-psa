<?php
/**
 * Resolución de rutas de archivos de documentos_oportunidades (local vs producción).
 */

require_once __DIR__.'/../app/Storage/StorageManager.php';

function documentos_oportunidad_base_dir(): string {
    static $base = null;
    if ($base === null) {
        $base = realpath(__DIR__ . '/..') ?: dirname(__DIR__);
    }
    return $base;
}

/**
 * @return string|null Ruta absoluta legible, o null si no existe en el servidor.
 */
function documentos_oportunidad_resolver_ruta(array $doc): ?string {
    $base = documentos_oportunidad_base_dir();
    $roots = [
        realpath($base . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'private' . DIRECTORY_SEPARATOR . 'oportunidades'),
    ];
    $roots = array_values(array_filter($roots));
    $candidatos = [];

    if (!empty($doc['ruta_archivo'])) {
        $ruta = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, trim($doc['ruta_archivo']));
        if ($ruta !== '') {
            if (preg_match('#^[a-zA-Z]:\\\\#', $ruta) || strpos($ruta, DIRECTORY_SEPARATOR) === 0) {
                $candidatos[] = $ruta;
            } else {
                $candidatos[] = $base . DIRECTORY_SEPARATOR . $ruta;
            }
            $rp = realpath($ruta);
            if ($rp !== false) {
                $candidatos[] = $rp;
            }
        }
    }

    foreach ($candidatos as $path) {
        $real = $path !== '' ? realpath($path) : false;
        if ($real !== false && is_file($real) && is_readable($real)) {
            foreach ($roots as $root) {
                if ($real === $root || str_starts_with($real, $root . DIRECTORY_SEPARATOR)) return $real;
            }
        }
    }

    return null;
}

/**
 * Valida el contenido real y almacena un documento con extensión controlada.
 * @return array{nombre_archivo:string,nombre_original:string,ruta_archivo:string,tamano_archivo:int,tipo_mime:string}
 */
function documentos_oportunidad_guardar_upload(array $archivo, int $oportunidadId): array {
    if ($oportunidadId < 1) throw new InvalidArgumentException('Oportunidad inválida para almacenar el documento.');
    $extensiones = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'text/plain' => 'txt',
    ];
    $guardado = StorageManager::forProject(documentos_oportunidad_base_dir())->storeUpload(
        $archivo,
        'storage/private/oportunidades/'.$oportunidadId,
        $extensiones,
        10 * 1024 * 1024
    );

    return [
        'nombre_archivo' => $guardado['stored_name'],
        'nombre_original' => $guardado['original_name'],
        'ruta_archivo' => $guardado['relative_path'],
        'tamano_archivo' => $guardado['size'],
        'tipo_mime' => $guardado['mime'],
    ];
}

function documentos_oportunidad_eliminar_archivo_guardado(?array $guardado): void {
    if (!$guardado || empty($guardado['ruta_archivo'])) return;
    $ruta = documentos_oportunidad_base_dir() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $guardado['ruta_archivo']);
    if (is_file($ruta)) @unlink($ruta);
}
