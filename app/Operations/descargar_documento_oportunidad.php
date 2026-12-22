<?php
require_once dirname(__DIR__, 2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/db.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/rbac_config.php';
require_once 'includes/oportunidades_module.php';
$auth=new AuthMiddleware();
if(!$auth->getUserId()){http_response_code(401);echo 'No autorizado';exit;}
if(!$auth->getRBAC()->hasPermission('oportunidades.view')){http_response_code(403);echo 'Sin permiso para ver documentos de oportunidades.';exit;}
try{
    $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
    if(!$id)throw new InvalidArgumentException('ID de documento requerido.');
    $documento=oportunidades_documentos_service($pdo)->obtener((int)$id);
    $scope=CrmVisibility::responsibleScope($auth);if(!CrmVisibility::canAccessResponsibleRecord($pdo,'oportunidad',(int)($documento['oportunidad_id']??0),$scope))throw new InvalidArgumentException('Documento no encontrado.');
    $ruta=documentos_oportunidad_resolver_ruta($documento);
    if($ruta===null){http_response_code(404);echo 'Archivo no encontrado en el servidor';exit;}
    $mime=$documento['tipo_mime']?:mime_content_type($ruta)?:'application/octet-stream';
    $nombre=str_replace(['"',"\r","\n"],'',(string)($documento['nombre_original']?:basename($ruta)));
    $inline=($_GET['ver']??'')==='1'&&in_array($mime,['application/pdf','image/jpeg','image/png','image/gif','image/webp'],true);
    header('Content-Type: '.$mime);
    header("Content-Disposition: ".($inline?'inline':'attachment')."; filename=\"".addcslashes($nombre,'\\"')."\"; filename*=UTF-8''".rawurlencode($nombre));
    header('X-Content-Type-Options: nosniff');
    header('Content-Length: '.filesize($ruta));
    header('Cache-Control: private, max-age=3600');
    readfile($ruta);
}catch(InvalidArgumentException $e){http_response_code(404);echo $e->getMessage();}
catch(Throwable $e){http_response_code(500);echo 'Error al descargar el documento.';error_log($e->getMessage());}
