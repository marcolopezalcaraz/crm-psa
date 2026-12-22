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

// Verificar permisos para el dashboard de usuario
$auth->requirePermission('dashboard.usuario');

// Obtener información del usuario
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();
$registro_stats=actividades_estadisticas($pdo);

// Racha de meses consecutivos en Top 5
$stmt = $pdo->prepare("
    SELECT DISTINCT anio, mes
    FROM top5_mensual
    WHERE user_id = ?
    ORDER BY anio DESC, mes DESC
");
$stmt->execute([$user_id]);
$top5_meses = $stmt->fetchAll(PDO::FETCH_ASSOC);

function obtenerRachaTop5($meses) {
    if (empty($meses)) {
        return 0;
    }

    $racha = 1;
    $anio_actual = (int)$meses[0]['anio'];
    $mes_actual = (int)$meses[0]['mes'];

    for ($i = 1; $i < count($meses); $i++) {
        $mes_esperado = $mes_actual - 1;
        $anio_esperado = $anio_actual;
        if ($mes_esperado === 0) {
            $mes_esperado = 12;
            $anio_esperado--;
        }

        if ((int)$meses[$i]['anio'] === $anio_esperado && (int)$meses[$i]['mes'] === $mes_esperado) {
            $racha++;
            $anio_actual = $anio_esperado;
            $mes_actual = $mes_esperado;
        } else {
            break;
        }
    }

    return $racha;
}

$top5_racha = obtenerRachaTop5($top5_meses);
$top5_premio_objetivo = 5;

// Obtener el departamento del usuario logueado
$stmt = $pdo->prepare("SELECT departamento_id FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_departamento = $stmt->fetchColumn();

$mes_actual = date('Y-m');
$solo_fecha_hoy = defined('ACTIVIDADES_SOLO_FECHA_HOY') ? ACTIVIDADES_SOLO_FECHA_HOY : false;

$top_actividades=$registro_stats->topActividadesUsuario((int)$user_id,$mes_actual,5);
$top_clientes=$registro_stats->topClientesUsuario((int)$user_id,$mes_actual,5);
$horas_por_cliente=$registro_stats->horasClientesUsuario((int)$user_id,$mes_actual,10);
$actividades_por_tipo=$registro_stats->topActividadesUsuario((int)$user_id,$mes_actual,8);

// Calcular días del mes actual
$primer_dia = $mes_actual . '-01';
$ultimo_dia = date('Y-m-t', strtotime($primer_dia));
$dias_mes = [];
for ($d = 1; $d <= (int)date('t', strtotime($primer_dia)); $d++) {
    $dias_mes[] = sprintf('%02d', $d);
}

// Función para determinar si es fin de semana
function esFinDeSemana($fecha) {
    $dia_semana = date('N', strtotime($fecha)); // 1=Lunes, 7=Domingo
    return $dia_semana >= 6; // Sábado (6) o Domingo (7)
}

// Función para obtener emoji y color según tipo de día
function getDiaInfo($fecha) {
    if (esDiaFeriado($fecha)) {
        return [
            'tipo' => 'feriado',
            'emoji' => '🎉',
            'color' => '#1e3a8a', // Azul oscuro para feriados
            'tooltip' => 'Feriado - Día de celebración'
        ];
    } elseif (esFinDeSemana($fecha)) {
        return [
            'tipo' => 'fin_semana',
            'emoji' => '🏠',
            'color' => '#4ecdc4',
            'tooltip' => 'Fin de semana - Descanso merecido'
        ];
    } else {
        return [
            'tipo' => 'laboral',
            'emoji' => '📅',
            'color' => '#f7b731',
            'tooltip' => 'Día laboral sin registro'
        ];
    }
}

// Preparar datos gamificados para el chart
$dias_info = [];
foreach ($dias_mes as $dia) {
    $fecha = $mes_actual . '-' . $dia;
    $dias_info[] = getDiaInfo($fecha);
}

// Consultar días con registros
$dias_con_registros=$registro_stats->diasConRegistros((int)$user_id,$primer_dia,$ultimo_dia);

// Días sin registros
$dias_sin_registros = array_diff($dias_mes, array_map(function($d){ return sprintf('%02d', $d); }, $dias_con_registros));
sort($dias_sin_registros);

// Nombres de los meses
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
    7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];

// No necesitamos procesar el formulario aquí porque se enviará a profile-dashboard.php

$hoy = date('Y-m-d');
$actividad_hoy=$registro_stats->cantidadDia((int)$user_id,$hoy);
$registros_hoy=$registro_stats->registrosDia((int)$user_id,$hoy);
$horas_hoy_total = 0;
foreach ($registros_hoy as $r) {
    $calculo=calcularHorasNormalesYExtrasRegistro($r['hora_inicio'],$r['hora_fin'],$r['fecha_actividad']);
    $horas_hoy_total += $calculo['horas_normales']+$calculo['horas_extras'];
}
$horas_hoy_tm = round($horas_hoy_total * 60);
$horas_hoy_formato = floor($horas_hoy_tm / 60) . 'h ' . ($horas_hoy_tm % 60) . 'm';

// Obtener información del usuario y su departamento
$stmt = $pdo->prepare("
    SELECT u.*, d.nombre AS departamento_nombre
    FROM users u
    LEFT JOIN departamentos d ON u.departamento_id = d.id
    WHERE u.id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Datos para los selects del modal (igual que profile-dashboard.php)
$clientes = $pdo->query("SELECT id, nombre FROM clientes WHERE estado='Activo' ORDER BY nombre ASC")->fetchAll();
$departamentos = $pdo->query("SELECT id, nombre FROM departamentos ORDER BY nombre ASC")->fetchAll();

// Configuración para componentes
$page_title = 'Dashboard de ' . htmlentities($user_name);
$page_description = 'Dashboard personal del usuario con estadísticas y métricas';
$include_datatables = false;
$include_charts = true;
require dirname(__DIR__, 2).'/views/actividades/usuario_dashboard.php';
