<?php

require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
require_once dirname(__DIR__, 3).'/includes/db.php';
require_once dirname(__DIR__, 3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 2).'/Wiki/VideoCatalog.php';

$auth = new AuthMiddleware();
if (!$auth->getUserId()) {
    http_response_code(401);
    exit;
}

// El video puede tardar varios minutos en transmitirse. Liberar la sesión evita
// bloquear las demás solicitudes del usuario mientras el navegador lo carga.
if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}

$root = dirname(__DIR__, 3);
$video = VideoCatalog::find($root, (string)($_GET['id'] ?? ''));
if (!$video || !$video['disponible']) {
    http_response_code(404);
    exit;
}

$path = $video['ruta'];
$size = filesize($path);
if ($size === false) {
    http_response_code(404);
    exit;
}

// En producción Apache entrega el archivo directamente. PHP conserva la
// autenticación, pero no ocupa un proceso durante toda la reproducción.
if (!empty($_SERVER['CRM_XSENDFILE'])) {
    header('Content-Type: video/mp4');
    header('Content-Disposition: inline; filename="'.basename($video['archivo']).'"');
    header('Cache-Control: private, max-age=3600');
    header('X-Sendfile: '.$path);
    exit;
}

$start = 0;
$end = $size - 1;
if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $match)) {
    if ($match[1] !== '') {
        $start = (int)$match[1];
    }
    if ($match[2] !== '') {
        $end = min((int)$match[2], $end);
    }
    if ($start > $end || $start >= $size) {
        header('Content-Range: bytes */'.$size);
        http_response_code(416);
        exit;
    }
    http_response_code(206);
    header("Content-Range: bytes {$start}-{$end}/{$size}");
}

$length = $end - $start + 1;
header('Content-Type: video/mp4');
header('Accept-Ranges: bytes');
header('Content-Length: '.$length);
header('Content-Disposition: inline; filename="'.basename($video['archivo']).'"');
header('Cache-Control: private, max-age=3600');

if ($_SERVER['REQUEST_METHOD'] === 'HEAD') {
    exit;
}

while (ob_get_level() > 0) {
    ob_end_clean();
}

$handle = fopen($path, 'rb');
if ($handle === false) {
    http_response_code(500);
    exit;
}
fseek($handle, $start);
$remaining = $length;
while ($remaining > 0 && !feof($handle)) {
    $chunk = fread($handle, min(1024 * 1024, $remaining));
    if ($chunk === false) {
        break;
    }
    echo $chunk;
    $remaining -= strlen($chunk);
    flush();
}
fclose($handle);
exit;
