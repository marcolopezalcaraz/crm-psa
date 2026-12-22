<?php
require_once dirname(__DIR__, 2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/contratos_module.php';
require_once 'includes/cotizador_module.php';
require_once dirname(__DIR__).'/Dashboards/AdminDashboardOperationalRepository.php';

// Inicializar RBAC
$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();

// Obtener información del usuario
$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();

// Verificar permisos para esta página
$current_page = 'index-dashboard.php';
$required_permissions = getPagePermissions($current_page);

if (!$rbac->hasAnyPermission($required_permissions)) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

// Inicialización de métricas y arrays para evitar errores si ocurre una excepción
$total_clientes = 0;
$clientes_inactivos = 0;
$total_prospectos = 0;
$prospectos_activos = 0;
$total_oportunidades = 0;
$valor_pipeline = 0;
$total_contratos = 0;
$contratos_vigentes = 0;
$valor_contratos_pyg = 0;
$valor_contratos_usd = 0;
$contratos_por_moneda = [];
$cantidad_contratos_pyg = 0;
$cantidad_contratos_usd = 0;

$total_conversiones = 0;
$total_seguimientos = 0;
$actividades_hoy = 0;
$actividades_semana = 0;
$total_servicios = 0;
$prospectos_por_estado = [];
$oportunidades_por_etapa = [];
$contratos_por_estado = [];

$actividad_reciente = [];
$top_clientes = [];
$top_prospectos = [];
$top_contratos = [];
$alertas = [];
$dashboard_operativo = AdminDashboardOperationalRepository::vacio();
$formatear_entero = static fn($valor): string => number_format((float) $valor, 0, ',', '.');
$formatear_pyg = static fn($valor): string => 'Gs. ' . number_format((float) $valor, 0, ',', '.');
$formatear_usd = static fn($valor): string => '$ ' . number_format((float) $valor, 2, ',', '.');

try {
    // ===== MÉTRICAS DE CLIENTES =====
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes WHERE estado = 'Activo'");
    $total_clientes = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes WHERE estado = 'Inactivo'");
    $clientes_inactivos = $stmt->fetch()['total'];
    
    // ===== MÉTRICAS DE PROSPECTOS =====
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes_potenciales");
    $total_prospectos = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes_potenciales WHERE estado != 'Descartado'");
    $prospectos_activos = $stmt->fetch()['total'];
    
    // ===== MÉTRICAS DE OPORTUNIDADES =====
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM oportunidades");
    $total_oportunidades = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT SUM(valor_propuesto) as total FROM oportunidades WHERE etapa NOT IN ('Cerrado Ganado', 'Cerrado Perdido')");
    $valor_pipeline = $stmt->fetch()['total'] ?? 0;
    
    // ===== MÉTRICAS DE CONTRATOS =====
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM contratos");
    $total_contratos = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM contratos WHERE estado = 'vigente'");
    $contratos_vigentes = $stmt->fetch()['total'];
    
    // Valor total de contratos por moneda
    $stmt = $pdo->query("SELECT SUM(valor_contratado) as total FROM contratos WHERE estado != 'Cancelado' AND moneda = 'PYG'");
    $valor_contratos_pyg = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $pdo->query("SELECT SUM(valor_contratado) as total FROM contratos WHERE estado != 'Cancelado' AND moneda = 'USD'");
    $valor_contratos_usd = $stmt->fetch()['total'] ?? 0;
    
    // Contratos por moneda
    $stmt = $pdo->query("SELECT COALESCE(NULLIF(TRIM(moneda), ''), 'Sin especificar') moneda, COUNT(*) as cantidad FROM contratos WHERE estado != 'Cancelado' GROUP BY COALESCE(NULLIF(TRIM(moneda), ''), 'Sin especificar')");
    $contratos_por_moneda = $stmt->fetchAll();
    
    // Cantidad de contratos por moneda para las cards
    $cantidad_contratos_pyg = 0;
    $cantidad_contratos_usd = 0;
    
    foreach ($contratos_por_moneda as $moneda) {
        if ($moneda['moneda'] == 'PYG') {
            $cantidad_contratos_pyg = $moneda['cantidad'];
        } elseif ($moneda['moneda'] == 'USD') {
            $cantidad_contratos_usd = $moneda['cantidad'];
        }
    }
    

    // ===== MÉTRICAS DE CONVERSIONES =====
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM conversiones_prospecto_cliente");
    $total_conversiones = $stmt->fetch()['total'];
    
    // ===== MÉTRICAS DE SEGUIMIENTO =====
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM seguimiento_clientes");
    $total_seguimientos = $stmt->fetch()['total'];
    
    // ===== MÉTRICAS DE ACTIVIDADES =====
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM registros WHERE fecha_actividad = CURDATE()");
        $actividades_hoy = $stmt->fetch()['total'];
        
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM registros WHERE fecha_actividad >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
        $actividades_semana = $stmt->fetch()['total'];
    } catch (PDOException $e) {
        $actividades_hoy = 0;
        $actividades_semana = 0;
    }
    
    // ===== MÉTRICAS DE SERVICIOS =====
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM servicios WHERE activo = 1");
    $total_servicios = $stmt->fetch()['total'];
    
    // ===== DATOS PARA GRÁFICOS =====
    // Prospectos por estado
    $stmt = $pdo->query("SELECT estado, COUNT(*) as cantidad FROM clientes_potenciales GROUP BY estado");
    $prospectos_por_estado = $stmt->fetchAll();
    
    // Oportunidades por etapa
    $stmt = $pdo->query("SELECT COALESCE(NULLIF(TRIM(etapa), ''), 'Sin especificar') etapa, COUNT(*) as cantidad, SUM(valor_estimado) as valor FROM oportunidades GROUP BY COALESCE(NULLIF(TRIM(etapa), ''), 'Sin especificar')");
    $oportunidades_por_etapa = $stmt->fetchAll();
    
    // Contratos por estado
    $stmt = $pdo->query("SELECT COALESCE(NULLIF(TRIM(estado), ''), 'Sin especificar') estado, COUNT(*) as cantidad FROM contratos GROUP BY COALESCE(NULLIF(TRIM(estado), ''), 'Sin especificar')");
    $contratos_por_estado = $stmt->fetchAll();
    

    // ===== ACTIVIDAD RECIENTE =====
    try {
        $actividad_reciente = $pdo->query("
            (SELECT 'cliente' as tipo, c.nombre, 'Nuevo cliente registrado' as accion, c.created_at as fecha
             FROM clientes c 
             WHERE c.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY))
            UNION ALL
            (SELECT 'prospecto' as tipo, cp.nombre, CONCAT('Avanzó a: ', cp.estado) as accion, cp.updated_at as fecha
             FROM clientes_potenciales cp 
             WHERE cp.updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY))
            UNION ALL
            (SELECT 'contrato' as tipo,
                    COALESCE(NULLIF(co.numero_contrato, ''), LEFT(co.descripcion, 80), CONCAT('Contrato #', co.id)) nombre,
                    CONCAT('Estado: ', co.estado) as accion, co.fecha_actualizacion as fecha
              FROM contratos co 
              WHERE co.fecha_actualizacion >= DATE_SUB(NOW(), INTERVAL 7 DAY))

            ORDER BY fecha DESC LIMIT 10
        ")->fetchAll();
    } catch (PDOException $e) {
        $actividad_reciente = [];
    }
    
    // ===== ALERTAS Y TAREAS PENDIENTES =====
    try {
        $propuestas_alertas = oportunidades_propuestas_contar_alertas_dashboard($pdo);
        $alertas = [
            'contratos_vencer' => $pdo->query("SELECT COUNT(*) FROM contratos WHERE fecha_fin_estimada BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)")->fetchColumn(),
            'prospectos_sin_contacto' => $pdo->query("SELECT COUNT(*) FROM clientes_potenciales WHERE fecha_contacto < DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetchColumn(),
            'oportunidades_estancadas' => $pdo->query("SELECT COUNT(*) FROM oportunidades WHERE updated_at < DATE_SUB(NOW(), INTERVAL 14 DAY)")->fetchColumn(),
            'propuestas_vencidas' => $propuestas_alertas['propuestas_vencidas'],
            'propuestas_por_vencer' => $propuestas_alertas['propuestas_por_vencer'],
        ];
    } catch (PDOException $e) {
        $alertas = [
            'contratos_vencer' => 0,
            'prospectos_sin_contacto' => 0,
            'oportunidades_estancadas' => 0,
            'propuestas_vencidas' => 0,
            'propuestas_por_vencer' => 0,
        ];
    }
    
    // ===== TOP 5 DATOS =====
    try {
        $top_clientes = $pdo->query("SELECT id, nombre, ruc FROM clientes WHERE estado = 'Activo' ORDER BY id DESC LIMIT 5")->fetchAll();
        $top_prospectos = $pdo->query("SELECT id, nombre, empresa, estado, valor_estimado, probabilidad_conversion
                FROM clientes_potenciales
                WHERE LOWER(TRIM(COALESCE(estado, ''))) <> 'convertido'
                ORDER BY valor_estimado DESC LIMIT 5")->fetchAll();
        $top_contratos = $pdo->query("SELECT c.id, COALESCE(NULLIF(c.numero_contrato, ''), LEFT(c.descripcion, 80), CONCAT('Contrato #', c.id)) titulo,
                    c.valor_contratado, c.moneda, c.estado, cli.nombre cliente_nombre
                FROM contratos c
                LEFT JOIN clientes cli ON cli.id = c.cliente_id
                ORDER BY c.valor_contratado DESC LIMIT 5")->fetchAll();
    } catch (PDOException $e) {
        $top_clientes = [];
        $top_prospectos = [];
        $top_contratos = [];
    }
    
} catch (PDOException $e) {
    $error = "Error al cargar datos: " . $e->getMessage();
    $alertas = [];
}

try {
    $dashboard_operativo = (new AdminDashboardOperationalRepository($pdo))->resumen();
    if ($dashboard_operativo['operacion_disponible']) {
        $alertas['ejecuciones_pausadas'] = $dashboard_operativo['ejecuciones']['pausadas'];
        $alertas['ejecuciones_por_vencer'] = $dashboard_operativo['ejecuciones']['por_vencer'];
        $alertas['tareas_contractuales_vencidas'] = $dashboard_operativo['tareas']['vencidas'];
        $alertas['tareas_sin_responsable'] = $dashboard_operativo['tareas']['sin_responsable'];
        $alertas['contratos_horas_excedidas'] = $dashboard_operativo['horas']['contratos_excedidos'];
    }
    if ($dashboard_operativo['economia_disponible']) {
        $alertas['contratos_sin_costo'] = $dashboard_operativo['economia']['contratos_sin_costo'];
        $alertas['contratos_bajo_margen'] = $dashboard_operativo['economia']['contratos_bajo_margen'];
    }
    if ($dashboard_operativo['cotizador_disponible']) {
        $alertas['cotizaciones_margen_bajo'] = $dashboard_operativo['cotizador']['margen_bajo'];
    }
} catch (Throwable $e) {
    error_log('Dashboard operativo: '.$e->getMessage());
}

// Función para obtener el color de la prioridad
function getPrioridadColor($prioridad) {
    switch ($prioridad) {
        case 'Crítica': return 'danger';
        case 'Alta': return 'warning';
        case 'Media': return 'info';
        case 'Baja': return 'secondary';
        default: return 'secondary';
    }
}

// Función para obtener el color del estado
function getEstadoColor($estado) {
    $estadoNormalizado = mb_strtolower(trim((string)$estado), 'UTF-8');

    switch ($estadoNormalizado) {
        case 'activo':
        case 'vigente':
        case 'calificado':
        case 'convertido': return 'success';
        case 'finalizado': return 'primary';
        case 'en progreso':
        case 'contactado': return 'info';
        case 'nuevo': return 'primary';
        case 'renovado': return 'primary';
        case 'vencido': return 'warning';
        case 'cancelado': return 'danger';
        case 'borrador':
        case 'descartado': return 'secondary';
        default: return 'secondary';
    }
}

// Función para obtener el color del estado de referencias
function getEstadoReferenciaColor($estado) {
    switch ($estado) {
        case 'Convertida': return 'success';
        case 'Contactada': return 'info';
        case 'Nueva': return 'primary';
        case 'No Interesada': return 'danger';
        default: return 'secondary';
    }
}

// Configuración para head.php
$page_title = 'Dashboard Principal | Russell Bedford Paraguay';
$page_description = 'Panel principal del sistema CRM de Russell Bedford Paraguay';
$page_author = 'Russell Bedford Paraguay';
$include_charts = true;
require dirname(__DIR__, 2).'/views/dashboards/admin.php';
