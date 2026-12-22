<?php
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/actividades_module.php';
require_once 'includes/feriados_paraguay.php';

$auth=new AuthMiddleware();
$auth->requirePermission('dashboard.usuario');
$user_name=$auth->getUserName(); $user_role=$auth->getUserRole(); $user_id=(int)$auth->getUserId();
$mes_actual=(string)($_GET['mes']??date('Y-m'));
if(!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/',$mes_actual))$mes_actual=date('Y-m');
$historial=actividades_usuario_historial($pdo);
$historial_top5=$historial->top5($user_id);
$meses=[1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'];

$mes_anterior=date('Y-m',strtotime('last month'));
$mes_anterior_anterior=date('Y-m',strtotime('last month -1 month'));
$metricas_anterior=$historial->dashboardArchivado($user_id,$mes_anterior);
$metricas_anterior_anterior=$historial->dashboardArchivado($user_id,$mes_anterior_anterior);
$resumenAnterior=$metricas_anterior?$historial->resumenRegistros($user_id,$mes_anterior):[];
$resumenPrevio=$metricas_anterior_anterior?$historial->resumenRegistros($user_id,$mes_anterior_anterior):[];
$total_horas_anterior=(float)($resumenAnterior['total_horas']??0); $total_actividades_anterior=(int)($resumenAnterior['total_actividades']??0); $total_clientes_anterior=(int)($resumenAnterior['total_clientes']??0);
$total_horas_anterior_anterior=(float)($resumenPrevio['total_horas']??0); $total_actividades_anterior_anterior=(int)($resumenPrevio['total_actividades']??0); $total_clientes_anterior_anterior=(int)($resumenPrevio['total_clientes']??0);
$variacion_horas=$total_horas_anterior_anterior>0?round((($total_horas_anterior-$total_horas_anterior_anterior)/$total_horas_anterior_anterior)*100,1):0;
$variacion_actividades=$total_actividades_anterior_anterior>0?round((($total_actividades_anterior-$total_actividades_anterior_anterior)/$total_actividades_anterior_anterior)*100,1):0;
$variacion_clientes=$total_clientes_anterior_anterior>0?round((($total_clientes_anterior-$total_clientes_anterior_anterior)/$total_clientes_anterior_anterior)*100,1):0;
$tendencias_6_meses=$historial->tendencias($user_id);
$historial_mes=$historial->dashboardArchivado($user_id,$mes_actual);
$top_actividades_historial=$historial_mes?json_decode($historial_mes['top_actividades']??'[]',true):[];
$top_clientes_historial=$historial_mes?json_decode($historial_mes['top_clientes']??'[]',true):[];
$horas_por_cliente_historial=$historial_mes?json_decode($historial_mes['horas_por_cliente']??'[]',true):[];
$actividades_por_tipo_historial=$historial_mes?json_decode($historial_mes['actividades_por_tipo']??'[]',true):[];
$horas_normales=(float)($historial_mes['horas_normales']??0); $horas_extras=(float)($historial_mes['horas_extras']??0);
$dias=$historial->diasSinRegistro($user_id,$mes_actual); $dias_mes=$dias['dias_mes']; $dias_sin_registros=$dias['dias_sin_registros'];
$dias_info=[];
foreach($dias_mes as $dia){
    $fecha=$mes_actual.'-'.$dia;
    if(esDiaFeriado($fecha)){
        $dias_info[]=['tipo'=>'feriado','emoji'=>'Feriado','tooltip'=>'Feriado'];
    }elseif((int)date('N',strtotime($fecha))>=6){
        $dias_info[]=['tipo'=>'fin_semana','emoji'=>'Descanso','tooltip'=>'Fin de semana'];
    }else{
        $dias_info[]=['tipo'=>'laboral','emoji'=>'','tooltip'=>'Día laboral'];
    }
}
$metas=$historial->metas($user_id,$mes_actual); $metas_historicas=$metas['historicas']; $historial_metas=$metas['seleccionada'];
require dirname(__DIR__,2).'/views/actividades/usuario_historial.php';
