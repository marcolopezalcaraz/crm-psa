<?php
require_once dirname(__DIR__,3).'/includes/bootstrap.php';
require_once dirname(__DIR__,3).'/app/Auth/AuthRoutes.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/config.php';
require_once 'includes/oportunidades_module.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();
$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();
if (!$rbac->hasAnyPermission(getPagePermissions(basename(__FILE__)))) {
    header('Location: '.AuthRoutes::accesoDenegado()); exit;
}

$oportunidad_id = $_GET['id'] ?? null;
if (!$oportunidad_id) { header('Location: '.OportunidadRoutes::dashboard()); exit; }

$repo_oportunidades = oportunidades_repository($pdo);
try {
    $scope=CrmVisibility::responsibleScope($auth);$customer_scope=CrmVisibility::customerScope($auth);extract(oportunidades_controller($pdo)->datosEdicion((int) $oportunidad_id, $pdo,$scope));
} catch (Throwable $e) {
    header('Location: '.OportunidadRoutes::dashboard(['error'=>$e->getMessage()])); exit;
}

$mensaje_error = '';
$mensaje_exito = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if(!CrmVisibility::canAccessResponsibleRecord($pdo,'oportunidad',(int)$oportunidad_id,$scope))throw new InvalidArgumentException('Oportunidad no encontrada.');
        if($scope!==null)$_POST['responsable_id']=$scope;
        oportunidades_controller($pdo)->actualizar((int) $oportunidad_id, $_POST, $_FILES, (int) $user_id);
        header('Location: '.OportunidadRoutes::dashboard(['mensaje'=>'oportunidad_actualizada'])); exit;
    } catch (Throwable $e) {
        $mensaje_error = 'Error al actualizar la oportunidad: ' . $e->getMessage();
        $oportunidad = $repo_oportunidades->buscarPorId((int) $oportunidad_id,$scope);
    }
}

if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'oportunidad_agregada') $mensaje_exito = 'Oportunidad creada exitosamente.';
extract($repo_oportunidades->catalogos(true));
if($scope!==null){$usuarios=array_values(array_filter($usuarios??[],fn($u)=>(int)($u['id']??0)===$scope));$prospectos=array_values(array_filter($prospectos??[],fn($p)=>CrmVisibility::canAccessResponsibleRecord($pdo,'prospecto',(int)($p['id']??0),$scope)));}
if($customer_scope!==null)$clientes=array_values(array_filter($clientes??[],fn($c)=>CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)($c['id']??0),$customer_scope)));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $mensaje_error !== '') {
    foreach (['etapa', 'prioridad', 'probabilidad'] as $campo) if (isset($_POST[$campo])) $oportunidad[$campo] = $_POST[$campo];
}

$etapa_guardada = trim((string) ($oportunidad['etapa'] ?? ''));
$prioridad_guardada = trim((string) ($oportunidad['prioridad'] ?? ''));
$moneda_act = strtoupper((string) ($oportunidad['moneda'] ?? 'PYG'));
$importe_editar_input = oportunidades_formatear_importe_presupuestado($oportunidad);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valor_moneda_origen'])) $importe_editar_input = trim((string) $_POST['valor_moneda_origen']);
$pyg_preview_editar = oportunidades_equivalente_pyg_fila($oportunidad);
$page_title = 'Editar Oportunidad | Russell Bedford Paraguay';
$page_description = 'Editar Oportunidad - Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';
require dirname(__DIR__,3) . '/views/oportunidades/editar.php';
