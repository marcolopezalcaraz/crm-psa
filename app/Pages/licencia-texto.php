<?php

require_once dirname(__DIR__, 2).'/includes/db.php';
require_once dirname(__DIR__, 2).'/includes/AuthMiddleware.php';

new AuthMiddleware();
$license = dirname(__DIR__, 2).'/LICENSE';
if (!is_file($license)) {
    http_response_code(404);
    exit('Texto de licencia no disponible.');
}

header('Content-Type: text/plain; charset=UTF-8');
header('Content-Disposition: inline; filename="LICENSE-AGPL-3.0.txt"');
readfile($license);
