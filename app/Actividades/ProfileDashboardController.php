<?php
// Incluir dependencias RBAC
require_once 'includes/db.php';
require_once 'includes/config.php';
require_once 'includes/rbac_config.php';
require_once 'includes/feriados_paraguay.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/actividades_module.php';

// Inicializar middleware de autenticación
$auth = new AuthMiddleware();

// Verificar permisos para el perfil (todos los roles pueden acceder)
$auth->requirePermission('perfil.view');

// Obtener información del usuario
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();
$registro_service = actividades_registro_service($pdo);
$registro_stats = actividades_estadisticas($pdo);

// Obtener el departamento del usuario logueado
$stmt = $pdo->prepare("SELECT departamento_id FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_departamento = $stmt->fetchColumn();

$hoy = date('Y-m-d');
$solo_fecha_hoy = defined('ACTIVIDADES_SOLO_FECHA_HOY') ? ACTIVIDADES_SOLO_FECHA_HOY : false;

// Filtros de fecha para la tabla de actividades
$fecha_desde = $_GET['fecha_desde'] ?? date('Y-m-01'); // Primer día del mes actual
$fecha_hasta = $_GET['fecha_hasta'] ?? date('Y-m-d');  // Hoy

// Función para obtener mes en español
function getMesEspanol() {
    $meses = [
        'Jan' => 'Ene',
        'Feb' => 'Feb', 
        'Mar' => 'Mar',
        'Apr' => 'Abr',
        'May' => 'May',
        'Jun' => 'Jun',
        'Jul' => 'Jul',
        'Aug' => 'Ago',
        'Sep' => 'Sep',
        'Oct' => 'Oct',
        'Nov' => 'Nov',
        'Dec' => 'Dic'
    ];
    
    $mes_ingles = date('M');
    return $meses[$mes_ingles] ?? $mes_ingles;
}

/**
 * Calcular horas extras basado en horario laboral y fines de semana
 * @param string $hora_inicio Hora de inicio en formato H:i:s
 * @param string $hora_fin Hora de fin en formato H:i:s
 * @param string $fecha Fecha de la actividad en formato Y-m-d
 * @return array ['horas_normales', 'horas_extras']
 */


/**
 * Formatear horas decimales como "Xh Ym" (ej. 8.98 → "8h 59m")
 * @param float $horas_decimal Horas en formato decimal
 * @return string
 */
function formatearHorasYMinutos($horas_decimal) {
    if ($horas_decimal == 0) return '0h 0m';
    $total_min = (int) round($horas_decimal * 60);
    $h = floor($total_min / 60);
    $m = $total_min % 60;
    return $h . 'h ' . $m . 'm';
}

/**
 * Calcular total de horas normales y extras para un período
 * @param int $user_id ID del usuario
 * @param string $periodo Período en formato Y-m o Y-m-d
 * @return array ['horas_normales', 'horas_extras', 'minutos_normales', 'minutos_extras']
 */
function calcularHorasPeriodo($user_id, $periodo) {
    global $registro_stats;
    $registros=$registro_stats->registrosPeriodoUsuario((int)$user_id,(string)$periodo);
    
    $total_horas_normales = 0;
    $total_horas_extras = 0;
    $total_minutos_normales = 0;
    $total_minutos_extras = 0;
    
    foreach ($registros as $registro) {
        $calculo = calcularHorasNormalesYExtrasRegistro($registro['hora_inicio'], $registro['hora_fin'], $registro['fecha_actividad']);
        
        $total_horas_normales += $calculo['horas_normales'];
        $total_horas_extras += $calculo['horas_extras'];
        
        // Convertir a minutos para precisión
        $total_minutos_normales += $calculo['horas_normales'] * 60;
        $total_minutos_extras += $calculo['horas_extras'] * 60;
    }
    
    return [
        'horas_normales' => round($total_horas_normales, 2),
        'horas_extras' => round($total_horas_extras, 2),
        'minutos_normales' => round($total_minutos_normales),
        'minutos_extras' => round($total_minutos_extras)
    ];
}

/**
 * Validar si una hora está dentro del rango de horas extras según el día
 * @param string $hora Hora en formato H:i:s
 * @param string $fecha Fecha en formato Y-m-d
 * @return bool True si es hora extra
 */
function esHoraExtra($hora, $fecha) {
    $hora_ts = strtotime($hora);
    
    if ($hora_ts === false) {
        return false;
    }
    
    // Obtener día de la semana (1=Lunes, 7=Domingo)
    $dia_semana = date('N', strtotime($fecha));
    
    // FINES DE SEMANA (Sábado=6, Domingo=7): horas extras desde 08:00
    if ($dia_semana >= 6) {
        $limite_fin_semana = strtotime('08:00:00');
        return $hora_ts >= $limite_fin_semana;
    }
    
    // DÍAS LABORALES (Lunes a Viernes): horas extras después de 17:31
    else {
        $limite_inicio = strtotime('17:31:00');
        return $hora_ts >= $limite_inicio;
    }
}

/**
 * Validar si un rango de horas está permitido para horas extras
 * @param string $hora_inicio Hora de inicio en formato H:i:s
 * @param string $hora_fin Hora de fin en formato H:i:s
 * @param string $fecha Fecha de la actividad en formato Y-m-d
 * @return array ['valido' => bool, 'mensaje' => string]
 */
function validarHorasExtras($hora_inicio, $hora_fin, $fecha) {
    if (empty($hora_inicio) || empty($hora_fin)) {
        return ['valido' => true, 'mensaje' => '']; // Sin horas, no hay validación
    }
    
    $inicio_ts = strtotime($hora_inicio);
    $fin_ts = strtotime($hora_fin);
    
    if ($inicio_ts === false || $fin_ts === false) {
        return ['valido' => false, 'mensaje' => 'Formato de hora inválido'];
    }
    
    // Verificar que la hora de fin sea después de la hora de inicio
    if ($fin_ts <= $inicio_ts) {
        return ['valido' => false, 'mensaje' => 'La hora de fin debe ser posterior a la hora de inicio'];
    }
    
    // Obtener día de la semana (1=Lunes, 7=Domingo)
    $dia_semana = date('N', strtotime($fecha));
    
    // FINES DE SEMANA (Sábado=6, Domingo=7): no hay restricciones, todas las horas son extras desde 08:00
    if ($dia_semana >= 6) {
        // Para fines de semana, solo validamos que no empiece antes de las 08:00
        $limite_inicio = strtotime('08:00:00');
        
        if ($inicio_ts < $limite_inicio) {
            return [
                'valido' => false, 
                'mensaje' => 'Los fines de semana no se pueden registrar horas antes de las 08:00'
            ];
        }
        
        // Si pasa la validación anterior, es válido
        return ['valido' => true, 'mensaje' => ''];
    }
    
    // DÍAS LABORALES (Lunes a Viernes): validar 17:31 - 00:00
    else {
        $limite_inicio = strtotime('17:31:00');
        
        // Verificar si alguna hora está en el rango de horas extras
        $inicio_es_extra = ($inicio_ts >= $limite_inicio);
        $fin_es_extra = ($fin_ts >= $limite_inicio);
        
        // Si alguna hora está en el rango de horas extras, ambas deben estar
        if ($inicio_es_extra || $fin_es_extra) {
            if (!$inicio_es_extra || !$fin_es_extra) {
                return [
                    'valido' => false, 
                    'mensaje' => 'Las horas extras solo se pueden registrar entre las 17:31 y 00:00. Ambas horas (inicio y fin) deben estar en este rango.'
                ];
            }
        }
    }
    
    return ['valido' => true, 'mensaje' => ''];
}



// Creación y edición normal delegadas al módulo de Actividades/Registros.
if($_SERVER['REQUEST_METHOD']==='POST'&&($_POST['action']??'')==='editar_actividad'){
    try{
        $registro_service->actualizarPropio((int)($_POST['actividad_id']??0),$_POST,(int)$user_id,$solo_fecha_hoy);header('Location: '.ActividadRoutes::perfil(['success'=>1,'message'=>'Actividad actualizada exitosamente.']));exit;
    }catch(DomainException|InvalidArgumentException $e){$mensaje_error=$e->getMessage();}
    catch(Throwable $e){error_log('Error guardando actividad: '.$e->getMessage());$mensaje_error='No se pudo guardar la actividad.';}
}

// Datos para la edición. Los clientes se buscan bajo demanda mediante el endpoint.
$departamentos = $pdo->query("SELECT id, nombre FROM departamentos ORDER BY nombre ASC")->fetchAll();

// Info del usuario y su departamento
$stmt = $pdo->prepare("
    SELECT u.*, d.nombre AS departamento_nombre, cp.nombre AS cargo_profesional_nombre
    FROM users u
    LEFT JOIN departamentos d ON u.departamento_id = d.id
    LEFT JOIN cargos_profesionales cp ON u.cargo_profesional_id = cp.id
    WHERE u.id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$registros=$registro_stats->listarPropios((int)$user_id,$fecha_desde,$fecha_hasta);

// --- HORAS TRABAJADAS ESTE MES (NORMALES Y EXTRAS) ---
$mes_actual = date('Y-m');
$calculo_horas = calcularHorasPeriodo($user_id, $mes_actual);

$total_horas_normales = $calculo_horas['horas_normales'];
$total_horas_extras = $calculo_horas['horas_extras'];
$total_minutos_normales = $calculo_horas['minutos_normales'];
$total_minutos_extras = $calculo_horas['minutos_extras'];

// Calcular total de horas (normales + extras) en formato horas y minutos
$total_minutos_totales = $total_minutos_normales + $total_minutos_extras;
$total_horas_mes = floor($total_minutos_totales / 60);
$total_minutos_mes = $total_minutos_totales % 60;
$total_horas_mes_decimal = $total_horas_normales + $total_horas_extras; // Para cálculos (meta, etc.)

// --- CANTIDAD DE CLIENTES ATENDIDOS ESTE MES ---
$mes_actual = date('Y-m');
$resumen_usuario_mes=$registro_stats->resumenUsuarioMes((int)$user_id,$mes_actual);$cantidad_clientes_mes=(int)($resumen_usuario_mes['clientes']??0);$cantidad_actividades_mes=(int)($resumen_usuario_mes['actividades']??0);

// --- ACTIVITIES PER MONTH (LAST 6 MONTHS, ENGLISH) ---
$months_en = [
    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June',
    7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
];

// Generate last 6 months (month, year)
$last_6_months = [];
for ($i = 5; $i >= 0; $i--) {
    $date = strtotime(date('Y-m-01') . " -$i months");
    $month = (int)date('n', $date);
    $year = (int)date('Y', $date);
    $last_6_months[] = [ 'month' => $month, 'year' => $year ];
}

// Query for hours in the last 6 months
$start_date = date('Y-m-01', strtotime('-5 months'));
$activities_6m_raw=$registro_stats->horasUltimosMeses((int)$user_id,$start_date);

// Index results by year-month
$activities_indexed = [];
foreach ($activities_6m_raw as $row) {
    $activities_indexed[(string)$row['periodo']] = (float)$row['horas'];
}

$labels_months = [];
$values_activities = [];
foreach ($last_6_months as $info) {
    $month = $info['month'];
    $year = $info['year'];
    $key = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
    $labels_months[] = $months_en[$month] . ' ' . $year;
    $values_activities[] = isset($activities_indexed[$key]) ? round($activities_indexed[$key], 1) : 0;
}
unset($info);

// --- Última actividad registrada ---
$ultima_actividad=$registro_stats->ultimaFechaUsuario((int)$user_id)??'Sin registros';

// Días hábiles del mes y días con registro
$dias_habiles_mes = 0;
$dias_con_registro = 0;

// Calcular días hábiles del mes (Lunes a Viernes) EXCLUYENDO días feriados
$mes_actual_num = date('n'); // Mes actual (1-12)
$anio_actual = date('Y'); // Año actual
$dias_habiles_mes = getDiasLaborales($mes_actual_num, $anio_actual);

// Días con registro en días laborables del mes (alineado con días hábiles del calendario)
$dias_con_registro = contarDiasLaboralesConRegistro($pdo, $user_id, $mes_actual);

// Contar fines de semana trabajados (solo del mes actual)
$fines_semana_trabajados=(int)($resumen_usuario_mes['fines_semana']??0);

// --- Horas trabajadas por semana ---
$semanas = [];
$horas_por_semana = [];
foreach($registro_stats->horasSemanasUsuario((int)$user_id,$mes_actual) as $row) {
    $semanas[] = "Semana " . $row['semana'];
    $horas_por_semana[] = round($row['horas'], 1);
}

// Verificar si hay actividades para la fecha de hoy
$actividad_hoy=$registro_stats->cantidadDia((int)$user_id,$hoy);

$no_actividades = ($actividad_hoy == 0);

// Horas cargadas hoy (para contador en vivo en modal)
$horas_hoy_calc = calcularHorasPeriodo($user_id, $hoy);
$horas_hoy_total = $horas_hoy_calc['horas_normales'] + $horas_hoy_calc['horas_extras'];
$horas_hoy_formato = formatearHorasYMinutos($horas_hoy_total);

// Consulta para top 5 usuarios por horas este mes - Cálculo Preciso
$mes_actual = date('Y-m');

// Obtener todos los registros del mes actual para calcular horas precisas
$registros_top5=$registro_stats->registrosMesGlobal();

// Calcular horas precisas por usuario usando la función calcularHorasNormalesYExtras
$horas_por_usuario_top5 = [];
foreach ($registros_top5 as $registro) {
    $usuario_id = $registro['user_id'];
    $usuario_nombre = $registro['usuario'];
    
    if (!isset($horas_por_usuario_top5[$usuario_id])) {
        $horas_por_usuario_top5[$usuario_id] = [
            'nombre' => $usuario_nombre,
            'total_horas' => 0
        ];
    }
    
    $calculo = calcularHorasNormalesYExtrasRegistro(
        $registro['hora_inicio'], 
        $registro['hora_fin'], 
        $registro['fecha_actividad']
    );
    
    $horas_por_usuario_top5[$usuario_id]['total_horas'] += 
        $calculo['horas_normales'] + $calculo['horas_extras'];
}

// Ordenar por horas totales y tomar top 5
uasort($horas_por_usuario_top5, function($a, $b) {
    return $b['total_horas'] - $a['total_horas'];
});

$top5_preciso = array_slice($horas_por_usuario_top5, 0, 5, true);
$top5_ids = array_keys($top5_preciso);
$es_top5 = in_array($user_id, $top5_ids);

// Configuración para el componente head
$page_title = 'Mi Perfil | Russell Bedford Paraguay';
$page_description = 'Dashboard personal del usuario';
$include_datatables = true;
$include_charts = true;
require dirname(__DIR__, 2).'/views/actividades/profile.php';
