<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/catalogos_module.php';

$auth=new AuthMiddleware();
$auth->requirePermission('actividades.catalogo');
$user_name=$auth->getUserName();$user_role=$auth->getUserRole();$user_id=$auth->getUserId();
$catalogo=actividad_catalogo_service($pdo);$mensaje_error='';$mensaje_exito='';

try {
    if($_SERVER['REQUEST_METHOD']==='POST'){$accion=(string)($_POST['accion']??'guardar');$mensaje_exito=$accion==='alternar'?$catalogo->alternar((int)($_POST['actividad_id']??0)):$catalogo->guardar($_POST);}
} catch(Throwable $e) {
    error_log('Catálogo actividades: '.$e->getMessage());
    $mensaje_error=$e instanceof InvalidArgumentException?$e->getMessage():'No se pudo procesar la actividad.';
}

$editar=filter_input(INPUT_GET,'editar',FILTER_VALIDATE_INT);
$actividad_editar=$editar?$catalogo->buscar($editar):null;
$departamentos=$catalogo->departamentos();$actividades=$catalogo->listar();
$page_title='Catálogo de Actividades | Russell Bedford Paraguay';$page_description='Gestión del catálogo de actividades del sistema CRM';$include_datatables=true;$include_charts=false;
require dirname(__DIR__,3).'/views/catalogos/actividades.php';
