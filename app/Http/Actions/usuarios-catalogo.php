<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/usuarios_module.php';

$auth=new AuthMiddleware();
$auth->requirePermission('usuarios.manage');
$user_name=$auth->getUserName();$user_role=$auth->getUserRole();$user_id=$auth->getUserId();$actor_es_super_admin=$auth->isSuperAdmin();
$repo=usuarios_repository($pdo);$service=usuarios_service($pdo);$mensaje_error='';$mensaje_exito='';

try{
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $accion=(string)($_POST['accion']??'guardar');
        if($accion==='guardar')$mensaje_exito=$service->guardar($_POST,(int)$user_id,$actor_es_super_admin);
        elseif($accion==='alternar')$mensaje_exito=$service->alternar((int)($_POST['usuario_id']??0),(int)$user_id,$actor_es_super_admin);
        else throw new InvalidArgumentException('Acción de usuario no válida.');
    }
}catch(Throwable$e){
    error_log('Catálogo usuarios: '.$e->getMessage());
    $mensaje_error=$e->getCode()==23000?'El email ya está registrado.':($e instanceof InvalidArgumentException||$e instanceof RuntimeException?$e->getMessage():'No se pudo procesar el usuario.');
}

$editar=filter_input(INPUT_GET,'editar',FILTER_VALIDATE_INT);
$usuario_editar=$editar?$repo->buscar($editar):null;
if($editar&&!$usuario_editar)$mensaje_error='El usuario solicitado no existe.';
if($usuario_editar&&!empty($usuario_editar['es_super_admin'])&&!$actor_es_super_admin){$mensaje_error='Solo un superadministrador puede editar esta cuenta protegida.';$usuario_editar=null;}
$departamentos=$repo->departamentos();$cargos_profesionales=$repo->cargosProfesionales();$usuarios=$repo->listar();$include_datatables=true;
require dirname(__DIR__,3).'/views/catalogos/usuarios.php';
