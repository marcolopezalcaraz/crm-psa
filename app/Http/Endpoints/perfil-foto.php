<?php

ob_start();
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/usuarios_module.php';

$auth=new AuthMiddleware();
$path=perfil_usuario_service($pdo)->fotoPath($auth->getUserId());
if(!is_file($path)){
    $path=dirname(__DIR__,3).'/img/undraw_profile.svg';
    $mime='image/svg+xml';
}else{
    $mime=(string)((new finfo(FILEINFO_MIME_TYPE))->file($path)?:'application/octet-stream');
}
while(ob_get_level()>0)ob_end_clean();
header('Content-Type: '.$mime);
header('Content-Length: '.filesize($path));
header('Cache-Control: private, no-cache, max-age=0');
header('Content-Disposition: inline; filename="foto-perfil"');
readfile($path);
