<?php
require_once dirname(__DIR__,2).'/includes/db.php';
require_once dirname(__DIR__,2).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,2).'/includes/contratos_module.php';

$auth=new AuthMiddleware();
if(!$auth->isAdmin()){header('Location: '.AuthRoutes::accesoDenegado());exit;}
$error='';$mensaje=($_GET['mensaje']??'')==='guardada'?'Tarea del catálogo guardada correctamente.':'';
$repo=contratos_tareas_catalogo_repository($pdo);
$edicion=!empty($_GET['id'])?$repo->buscar((int)$_GET['id']):null;
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{
        if(!validateCSRFToken($_POST['csrf_token']??''))throw new InvalidArgumentException('La sesión del formulario expiró. Recargue la página.');
        contratos_tareas_catalogo_service($pdo)->guardar($_POST,(int)$auth->getUserId());
        header('Location: '.ContratoRoutes::catalogoTareas(['mensaje'=>'guardada']));exit;
    }catch(InvalidArgumentException $e){$error=$e->getMessage();$edicion=$_POST;}
    catch(Throwable $e){error_log('Catálogo tareas contractuales: '.$e->getMessage());$error='No se pudo guardar la tarea del catálogo.';$edicion=$_POST;}
}
$tareas=$repo->listar(false);
$csrf_token=generateCSRFToken();$page_title='Catálogo de tareas contractuales';
require dirname(__DIR__,2).'/views/contratos/tareas_catalogo.php';
