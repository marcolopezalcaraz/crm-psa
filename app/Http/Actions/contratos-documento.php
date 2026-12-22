<?php
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/contratos_module.php';

$auth = new AuthMiddleware();
$auth->requirePermission('contratos.view');

$contratoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$contratoId) {
    http_response_code(404);
    exit('Documento no encontrado.');
}
$crmResponsibleScope=CrmVisibility::responsibleScope($auth);
if(!CrmVisibility::canAccessResponsibleRecord($pdo,'contrato',(int)$contratoId,$crmResponsibleScope)){
    http_response_code(404);
    exit('Documento no encontrado.');
}

$repository = new ContratoRepository($pdo);
$contrato = $repository->buscar((int)$contratoId);
$archivo = (new ContratoArchivoService())->resolverParaLectura($contrato['archivo_pdf'] ?? null);
if (!$contrato || !$archivo) {
    http_response_code(404);
    exit('Documento no encontrado.');
}

$numero = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string)$contrato['numero_contrato']);
$nombre = ($numero !== '' ? $numero : 'contrato').'.pdf';
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="'.$nombre.'"');
header('Content-Length: '.filesize($archivo));
header('X-Content-Type-Options: nosniff');
readfile($archivo);
exit;
