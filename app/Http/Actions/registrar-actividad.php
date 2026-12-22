<?php
require_once dirname(__DIR__,3).'/includes/db.php';
require_once dirname(__DIR__,3).'/includes/config.php';
require_once dirname(__DIR__,3).'/includes/rbac_config.php';
require_once dirname(__DIR__,3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,3).'/includes/actividades_module.php';
require_once dirname(__DIR__,3).'/includes/contratos_module.php';
require_once dirname(__DIR__,3).'/includes/contratos_asignaciones_notificaciones_helper.php';
$auth=new AuthMiddleware(); $auth->requirePermission('perfil.view');
$user_id=(int)$auth->getUserId(); $user_name=$auth->getUserName(); $user_role=$auth->getUserRole();
$solo_fecha_hoy=defined('ACTIVIDADES_SOLO_FECHA_HOY')?ACTIVIDADES_SOLO_FECHA_HOY:false;
$error=''; $modal=!empty($_GET['modal'])||!empty($_POST['modal']);
if($modal){header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');header('Pragma: no-cache');}
$ajax=!empty($_POST['ajax'])||strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH']??''))==='xmlhttprequest';
$preseleccion=(int)($_GET['asignacion_id']??$_POST['contrato_asignacion_id']??0);
$s=$pdo->prepare("SELECT ca.id asignacion_id,ca.contrato_id,ca.tipo,ca.titulo tarea_titulo,e.id ejecucion_id,e.titulo ejecucion_titulo,e.descripcion ejecucion_descripcion,e.periodo_desde,e.periodo_hasta,c.numero_contrato,c.cliente_id,cli.nombre cliente_nombre,(SELECT COUNT(*) FROM contratos_ejecuciones e2 WHERE e2.contrato_id=e.contrato_id AND (e2.created_at<e.created_at OR (e2.created_at=e.created_at AND e2.id<=e.id))) orden_ejecucion FROM contratos_asignaciones ca JOIN contratos_ejecuciones e ON e.id=ca.ejecucion_id JOIN contratos c ON c.id=ca.contrato_id JOIN clientes cli ON cli.id=c.cliente_id WHERE (ca.usuario_id=? OR EXISTS(SELECT 1 FROM contratos_asignacion_responsables ar WHERE ar.asignacion_id=ca.id AND ar.usuario_id=?)) AND ca.estado IN('pendiente','en_progreso') AND e.estado NOT IN('pausada','completada','cancelada') ORDER BY ca.tipo='tarea' DESC,ca.fecha_limite IS NULL,ca.fecha_limite,e.created_at DESC");
$s->execute([$user_id,$user_id]); $ejecuciones=$s->fetchAll(PDO::FETCH_ASSOC);
$ejecucion_preseleccionada=null;
if($preseleccion>0){foreach($ejecuciones as$opcion){if((int)$opcion['asignacion_id']===$preseleccion){$ejecucion_preseleccionada=$opcion;break;}}if($ejecucion_preseleccionada){$ejecuciones=[$ejecucion_preseleccionada];}else{$preseleccion=0;}}
if($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        if(($_POST['tipo_registro']??'')==='contrato'&&!empty($_POST['estado_tarea'])) { $guardado=contratos_registro_service($pdo)->actualizarTarea($_POST,$user_id,$solo_fecha_hoy); contratos_asignaciones_notificar_responsable_horas_cargadas($pdo,$guardado['asignacion_id'],$guardado['registro_id'],$user_id); }
        elseif(($_POST['tipo_registro']??'')==='contrato') { $guardado=contratos_registro_service($pdo)->registrar($_POST,$user_id,$solo_fecha_hoy); contratos_asignaciones_notificar_responsable_horas_cargadas($pdo,$guardado['asignacion_id'],$guardado['registro_id'],$user_id); }
        else { actividades_registro_service($pdo)->crearPropio($_POST,$user_id,$solo_fecha_hoy); }
        if($ajax) { header('Content-Type: application/json; charset=utf-8'); echo json_encode(['success'=>true],JSON_UNESCAPED_UNICODE); exit; }
        header('Location: '.ActividadRoutes::registrar(['success'=>1]+($modal?['modal'=>1]:[]))); exit;
    } catch(DomainException|InvalidArgumentException $e) { $error=$e->getMessage(); }
    catch(Throwable $e) { error_log('Registro unificado: '.$e->getMessage()); $error='No se pudo registrar la actividad.'; }
    if($ajax) { http_response_code(422); header('Content-Type: application/json; charset=utf-8'); echo json_encode(['success'=>false,'error'=>$error],JSON_UNESCAPED_UNICODE); exit; }
}
$clientes=$pdo->query("SELECT id,nombre FROM clientes WHERE estado='Activo' ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$departamentos=$pdo->query('SELECT id,nombre FROM departamentos ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
$actividades=$pdo->query('SELECT a.id,a.descripcion,a.departamento_id,d.nombre departamento_nombre FROM actividades a LEFT JOIN departamentos d ON d.id=a.departamento_id WHERE a.activo=1 ORDER BY d.nombre,a.descripcion')->fetchAll(PDO::FETCH_ASSOC);
$stmtDepartamento=$pdo->prepare('SELECT departamento_id FROM users WHERE id=?');
$stmtDepartamento->execute([$user_id]);
$departamento_usuario_id=(int)($stmtDepartamento->fetchColumn()?:0);
$departamento_seleccionado=(int)($_POST['departamento_id']??$departamento_usuario_id);
$page_title='Registrar actividad';
require dirname(__DIR__,3).'/views/actividades/registrar.php';
