<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/rbac_admin_module.php';
$auth=new AuthMiddleware();$auth->requirePermission('usuarios.manage');
$user_name=$auth->getUserName();$user_role=$auth->getUserRole();$user_id=$auth->getUserId();
$mensaje_error='';$mensaje_exito='';$service=rbac_admin_service($pdo);
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{
        $accion=(string)($_POST['action']??'');
        if(!in_array($accion,['asignar_permiso','remover_permiso'],true))throw new InvalidArgumentException('Acción de permisos no válida.');
        $mensaje_exito=$service->cambiar((int)($_POST['role_id']??0),(int)($_POST['permission_id']??0),$accion==='asignar_permiso');
        $auth->clearPermissionCache();
    }catch(InvalidArgumentException|RuntimeException $e){$mensaje_error=$e->getMessage();}
    catch(Throwable$e){error_log('Error administrando RBAC: '.$e->getMessage());$mensaje_error='No se pudo actualizar el permiso.';}
}
extract($service->dashboard(),EXTR_SKIP);
require dirname(__DIR__,2).'/views/administracion/permisos.php';
