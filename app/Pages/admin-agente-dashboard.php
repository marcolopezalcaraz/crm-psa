<?php
require_once 'includes/db.php';require_once 'includes/rbac_config.php';require_once 'includes/AuthMiddleware.php';require_once 'includes/actividades_module.php';
$auth=new AuthMiddleware();$auth->requirePermission('dashboard.agente');$user_name=$auth->getUserName();$user_role=$auth->getUserRole();$user_id=$auth->getUserId();
$stats=actividades_estadisticas($pdo);$dashboard=actividades_agente_dashboard($pdo);
$total_clientes=$dashboard->clientesActivos();$actividades_mes=$stats->actividadesMesGlobal();$minutos=$stats->minutosMesGlobal();$total_horas_mes=intdiv($minutos,60);$total_minutos_mes=$minutos%60;
$actividades_por_departamento=$stats->actividadesDepartamentoMes();$horas_por_cliente=$stats->horasClientesMes(10);$actividades_por_tipo=$stats->actividadesTipoMes(8);
$porUsuario=[];foreach($stats->registrosMesGlobal()as$r){$id=(int)$r['user_id'];$porUsuario[$id]??=['usuario'=>$r['usuario'],'horas'=>0];$calculo=calcularHorasNormalesYExtrasRegistro($r['hora_inicio'],$r['hora_fin'],$r['fecha_actividad']);$porUsuario[$id]['horas']+=$calculo['horas_normales']+$calculo['horas_extras'];}uasort($porUsuario,fn($a,$b)=>$b['horas']<=>$a['horas']);$top_usuarios=array_slice($porUsuario,0,5,true);
require dirname(__DIR__,2).'/views/actividades/admin_agente_dashboard.php';
