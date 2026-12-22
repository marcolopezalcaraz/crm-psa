<?php
// Incluir dependencias RBAC
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/actividades_module.php';

// Inicializar middleware de autenticación
$auth = new AuthMiddleware();

// Verificar permisos para el dashboard de agente
$auth->requirePermission('dashboard.agente');

// Obtener información del usuario
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();
$registro_stats=actividades_estadisticas($pdo);
$agente_dashboard=actividades_agente_dashboard($pdo);

/**
 * Calcular horas extras basado en horario laboral y fines de semana
 * @param string $hora_inicio Hora de inicio en formato H:i:s
 * @param string $hora_fin Hora de fin en formato H:i:s
 * @param string $fecha Fecha de la actividad en formato Y-m-d
 * @return array ['horas_normales', 'horas_extras']
 */


// Contar clientes activos
$total_clientes=$agente_dashboard->clientesActivos();

$actividades_mes=$registro_stats->actividadesMesGlobal();
$usuarios_activos=$registro_stats->usuariosActivos();

$minutos_mes_global=$registro_stats->minutosMesGlobal();$total_horas_mes=intdiv($minutos_mes_global,60);$total_minutos_mes=$minutos_mes_global%60;

// ===== DATOS PARA CHARTS =====

$actividades_por_departamento=$registro_stats->actividadesDepartamentoMes();

// 6. Top 5 Usuarios Más Activos por Horas (Barras Horizontales) - Cálculo Preciso
// Obtener todos los registros del mes actual para calcular horas precisas
$registros_mes=$registro_stats->registrosMesGlobal();

// Calcular horas precisas por usuario usando la función calcularHorasNormalesYExtras
$horas_por_usuario = [];
foreach ($registros_mes as $registro) {
    $usuario_id = $registro['user_id'];
    $usuario_nombre = $registro['usuario'];
    
    if (!isset($horas_por_usuario[$usuario_id])) {
        $horas_por_usuario[$usuario_id] = [
            'nombre' => $usuario_nombre,
            'total_horas' => 0
        ];
    }
    
    $calculo = calcularHorasNormalesYExtrasRegistro(
        $registro['hora_inicio'], 
        $registro['hora_fin'], 
        $registro['fecha_actividad']
    );
    
    $horas_por_usuario[$usuario_id]['total_horas'] += 
        $calculo['horas_normales'] + $calculo['horas_extras'];
}

// Ordenar por horas totales y tomar top 5
uasort($horas_por_usuario, function($a, $b) {
    return $b['total_horas'] - $a['total_horas'];
});

$top_usuarios = array_slice($horas_por_usuario, 0, 5, true);

// 8. Horas por Cliente (Barras)
$horas_por_cliente=$registro_stats->horasClientesMes(10);

// 7. Actividades por Tipo/Servicio (Dona)
$actividades_por_tipo=$registro_stats->actividadesTipoMes(8);

// ===== MÉTRICAS GLOBALES PARA COMPARATIVO =====

// Obtener métricas del mes anterior (para mostrar en Métricas Globales)
$mes_anterior = date('Y-m', strtotime('last month'));
$metricas_anterior=$agente_dashboard->metricaGlobal($mes_anterior);

// Obtener métricas del mes anterior al anterior (para comparativo)
$mes_anterior_anterior = date('Y-m', strtotime('last month -1 month'));
$metricas_anterior_anterior=$agente_dashboard->metricaGlobal($mes_anterior_anterior);

// Calcular variaciones porcentuales (mes anterior vs mes anterior al anterior)
$variacion_horas = 0;
$variacion_actividades = 0;
$variacion_clientes = 0;

if ($metricas_anterior && $metricas_anterior_anterior) {
    if ($metricas_anterior_anterior['total_horas_mes'] > 0) {
        $variacion_horas = round((($metricas_anterior['total_horas_mes'] - $metricas_anterior_anterior['total_horas_mes']) / $metricas_anterior_anterior['total_horas_mes']) * 100, 1);
    }
    if ($metricas_anterior_anterior['total_actividades_mes'] > 0) {
        $variacion_actividades = round((($metricas_anterior['total_actividades_mes'] - $metricas_anterior_anterior['total_actividades_mes']) / $metricas_anterior_anterior['total_actividades_mes']) * 100, 1);
    }
    if ($metricas_anterior_anterior['total_clientes_mes'] > 0) {
        $variacion_clientes = round((($metricas_anterior['total_clientes_mes'] - $metricas_anterior_anterior['total_clientes_mes']) / $metricas_anterior_anterior['total_clientes_mes']) * 100, 1);
    }
}

// Obtener tendencias de los últimos 6 meses para el gráfico
$tendencias_6_meses=$agente_dashboard->tendenciasGlobales();

// ===== ALERTAS CRÍTICAS - USUARIOS INACTIVOS =====

$usuarios_inactivos_hoy=$registro_stats->usuariosInactivos('hoy');
$total_inactivos_hoy = count($usuarios_inactivos_hoy);

// Usuarios que no han registrado actividades en los últimos 7 días
$usuarios_inactivos_7dias=$registro_stats->usuariosInactivos('7dias');
$total_inactivos_7dias = count($usuarios_inactivos_7dias);

// Usuarios activos que no han reportado en la semana actual (lunes a domingo)
$usuarios_inactivos_semana=$registro_stats->usuariosInactivos('semana');
$total_inactivos_semana = count($usuarios_inactivos_semana);

// Configuración para componentes
$page_title = "Dashboard Agente";
$page_description = "Panel de control del agente";
$include_datatables = false;
$include_charts = true;
require dirname(__DIR__, 2).'/views/actividades/agente_dashboard.php';
