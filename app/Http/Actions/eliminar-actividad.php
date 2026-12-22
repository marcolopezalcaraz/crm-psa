<?php
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/actividades_module.php';

$auth=new AuthMiddleware();
$auth->requirePermission('actividades.delete');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);header('Allow: POST');exit;}
$id=(int)($_POST['id']??0);
$soloHoy=defined('ACTIVIDADES_SOLO_FECHA_HOY')?ACTIVIDADES_SOLO_FECHA_HOY:true;
if($id<1){header('Location: '.ActividadRoutes::perfil(['error'=>'no_autorizado']));exit;}
try{actividades_registro_service($pdo)->eliminarPropio($id,(int)$auth->getUserId(),$soloHoy);header('Location: '.ActividadRoutes::perfil(['mensaje'=>'eliminado']));}
catch(DomainException $e){header('Location: '.ActividadRoutes::perfil(['error'=>$e->getMessage()]));}
catch(InvalidArgumentException $e){header('Location: '.ActividadRoutes::perfil(['error'=>'no_autorizado']));}
catch(Throwable $e){error_log('Error eliminando actividad: '.$e->getMessage());header('Location: '.ActividadRoutes::perfil(['error'=>'error_db']));}
exit;
