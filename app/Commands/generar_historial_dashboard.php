<?php
$basePath = dirname(__FILE__);

// Cambiar al directorio del script para que funcione desde cron
chdir(dirname(__DIR__, 2));
require 'includes/db.php';
require_once 'includes/feriados_paraguay.php';
require_once 'includes/registros_validacion_helper.php';

// Mes a procesar (ejemplo: '2024-06')
$mes = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m', strtotime('last month'));

/**
 * Calcular horas extras basado en horario laboral y fines de semana
 * @param string $hora_inicio Hora de inicio en formato H:i:s
 * @param string $hora_fin Hora de fin en formato H:i:s
 * @param string $fecha Fecha de la actividad en formato Y-m-d
 * @return array ['horas_normales', 'horas_extras']
 */


/**
 * Calcular total de horas normales y extras para un usuario en un período
 * @param int $user_id ID del usuario
 * @param string $periodo Período en formato Y-m
 * @return array ['horas_normales', 'horas_extras']
 */
function calcularHorasPeriodo($user_id, $periodo) {
    global $pdo;
    
    $sql = "
        SELECT 
            hora_inicio,
            hora_fin,
            fecha_actividad
        FROM registros 
        WHERE user_id = ? 
        AND fecha_actividad LIKE ?
        AND hora_inicio IS NOT NULL 
        AND hora_fin IS NOT NULL
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, "$periodo%"]);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $total_horas_normales = 0;
    $total_horas_extras = 0;
    
    foreach ($registros as $registro) {
        // Usar la fecha real del registro para calcular correctamente las horas extras
        $calculo = calcularHorasNormalesYExtrasRegistro($registro['hora_inicio'], $registro['hora_fin'], $registro['fecha_actividad']);
        $total_horas_normales += $calculo['horas_normales'];
        $total_horas_extras += $calculo['horas_extras'];
    }
    
    return [
        'horas_normales' => round($total_horas_normales, 2),
        'horas_extras' => round($total_horas_extras, 2)
    ];
}

// Obtener todos los usuarios activos
$stmt = $pdo->query("SELECT id FROM users WHERE activo = 1");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ===== METAS: feriados y días laborales en includes/feriados_paraguay.php =====

foreach ($usuarios as $usuario) {
    $user_id = $usuario['id'];

    // Top 5 actividades
    $stmt = $pdo->prepare("
        SELECT a.descripcion as actividad, COUNT(*) as cantidad
        FROM registros r
        JOIN actividades a ON r.actividad_id = a.id
        WHERE r.user_id = ? AND r.fecha_actividad LIKE ?
        GROUP BY a.id, a.descripcion
        ORDER BY cantidad DESC
        LIMIT 5
    ");
    $stmt->execute([$user_id, "$mes%"]);
    $top_actividades = $stmt->fetchAll();

    // Top 5 clientes
    $stmt = $pdo->prepare("
        SELECT c.nombre as cliente, COUNT(*) as cantidad
        FROM registros r
        JOIN clientes c ON r.cliente_id = c.id
        WHERE r.user_id = ? AND r.fecha_actividad LIKE ?
        GROUP BY c.id, c.nombre
        ORDER BY cantidad DESC
        LIMIT 5
    ");
    $stmt->execute([$user_id, "$mes%"]);
    $top_clientes = $stmt->fetchAll();

    // Horas por cliente
    $stmt = $pdo->prepare("
        SELECT c.nombre as cliente, SUM(TIMESTAMPDIFF(HOUR, r.hora_inicio, r.hora_fin)) as horas
        FROM registros r
        JOIN clientes c ON r.cliente_id = c.id
        WHERE r.user_id = ? AND r.fecha_actividad LIKE ? AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL
        GROUP BY c.id, c.nombre
        ORDER BY horas DESC
        LIMIT 10
    ");
    $stmt->execute([$user_id, "$mes%"]);
    $horas_por_cliente = $stmt->fetchAll();

    // Distribución de actividades por tipo
    $stmt = $pdo->prepare("
        SELECT a.descripcion as actividad, COUNT(*) as cantidad
        FROM registros r
        JOIN actividades a ON r.actividad_id = a.id
        WHERE r.user_id = ? AND r.fecha_actividad LIKE ?
        GROUP BY a.id, a.descripcion
        ORDER BY cantidad DESC
        LIMIT 8
    ");
    $stmt->execute([$user_id, "$mes%"]);
    $actividades_por_tipo = $stmt->fetchAll();

    // Calcular horas normales y extras para el usuario en el mes
    $horas_calculadas = calcularHorasPeriodo($user_id, $mes);
    $horas_normales = $horas_calculadas['horas_normales'];
    $horas_extras = $horas_calculadas['horas_extras'];
    
    // ===== CALCULAR META MENSUAL Y VERIFICAR SI SE ALCANZÓ =====
    $mes_num = (int)substr($mes, 5, 2); // Extraer mes del formato Y-m
    $anio_num = (int)substr($mes, 0, 4); // Extraer año del formato Y-m
    $dias_habiles_mes = getDiasLaborales($mes_num, $anio_num);
    $horas_por_dia_laboral = 8; // Meta estándar: 8 horas por día laboral
    $meta_mensual = $dias_habiles_mes * $horas_por_dia_laboral;
    
    // Calcular total de horas trabajadas (normales + extras)
    $total_horas_mes = $horas_normales + $horas_extras;
    
    // Verificar si alcanzó la meta
    $meta_alcanzada = ($total_horas_mes >= $meta_mensual);
    $horas_faltantes = $meta_mensual - $total_horas_mes;
    $horas_extra_sobre_meta = ($total_horas_mes > $meta_mensual) ? ($total_horas_mes - $meta_mensual) : 0;
    
    // Calcular porcentaje de cobertura
    $porcentaje_cobertura = ($meta_mensual > 0) ? round(($total_horas_mes / $meta_mensual) * 100, 2) : 0;
    
    $dias_con_registro = contarDiasLaboralesConRegistro($pdo, $user_id, $mes);

    // Insertar en historial (si no existe ya para ese usuario y mes)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM historial_dashboard_agente WHERE usuario_id = ? AND mes = ?
    ");
    $stmt->execute([$user_id, $mes]);
    if ($stmt->fetchColumn() == 0) {
        $stmt = $pdo->prepare("
            INSERT INTO historial_dashboard_agente
            (usuario_id, mes, top_actividades, top_clientes, horas_por_cliente, actividades_por_tipo, horas_extras, horas_normales)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $user_id,
            $mes,
            json_encode($top_actividades),
            json_encode($top_clientes),
            json_encode($horas_por_cliente),
            json_encode($actividades_por_tipo),
            $horas_extras,
            $horas_normales
        ]);
    } else {
        // Actualizar horas normales y extras si ya existe el registro
        $stmt = $pdo->prepare("
            UPDATE historial_dashboard_agente 
            SET horas_normales = ?, horas_extras = ? 
            WHERE usuario_id = ? AND mes = ?
        ");
        $stmt->execute([
            $horas_normales,
            $horas_extras,
            $user_id,
            $mes
        ]);
    }
    
    // ===== GUARDAR HISTORIAL DE METAS ALCANZADAS =====
    
    // Crear tabla de historial de metas si no existe
    $sql_crear_tabla = "
    CREATE TABLE IF NOT EXISTS historial_metas_alcanzadas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        mes INT NOT NULL,
        anio INT NOT NULL,
        meta_mensual DECIMAL(8,2) NOT NULL,
        horas_alcanzadas DECIMAL(8,2) NOT NULL,
        horas_extra DECIMAL(8,2) DEFAULT 0,
        dias_habiles_mes INT NOT NULL,
        dias_con_registro INT NOT NULL,
        porcentaje_cobertura DECIMAL(5,2) NOT NULL,
        meta_alcanzada BOOLEAN NOT NULL,
        horas_faltantes DECIMAL(8,2) DEFAULT 0,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_user_mes_anio (user_id, mes, anio),
        INDEX idx_user_mes_anio (user_id, mes, anio),
        INDEX idx_mes_anio (mes, anio),
        INDEX idx_fecha_registro (fecha_registro)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    
    try {
        $pdo->exec($sql_crear_tabla);
    } catch (PDOException $e) {
        // La tabla ya existe o hay un error, continuar
    }
    
    // Insertar o actualizar historial de metas
    $stmt_check_meta = $pdo->prepare("
        SELECT COUNT(*) FROM historial_metas_alcanzadas 
        WHERE user_id = ? AND mes = ? AND anio = ?
    ");
    $stmt_check_meta->execute([$user_id, $mes_num, $anio_num]);
    
    if ($stmt_check_meta->fetchColumn() == 0) {
        // Insertar nuevo registro de meta
        $stmt_insert_meta = $pdo->prepare("
            INSERT INTO historial_metas_alcanzadas
            (user_id, mes, anio, meta_mensual, horas_alcanzadas, 
             horas_extra, dias_habiles_mes, dias_con_registro, porcentaje_cobertura, 
             meta_alcanzada, horas_faltantes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt_insert_meta->execute([
            $user_id,
            $mes_num,
            $anio_num,
            $meta_mensual,
            $total_horas_mes,
            $horas_extra_sobre_meta,
            $dias_habiles_mes,
            $dias_con_registro,
            $porcentaje_cobertura,
            $meta_alcanzada ? 1 : 0,
            max(0, $horas_faltantes)
        ]);
    } else {
        // Actualizar registro existente
        $stmt_update_meta = $pdo->prepare("
            UPDATE historial_metas_alcanzadas 
            SET meta_mensual = ?, horas_alcanzadas = ?, horas_extra = ?, 
                dias_habiles_mes = ?, dias_con_registro = ?, porcentaje_cobertura = ?,
                meta_alcanzada = ?, horas_faltantes = ?
            WHERE user_id = ? AND mes = ? AND anio = ?
        ");
        $stmt_update_meta->execute([
            $meta_mensual,
            $total_horas_mes,
            $horas_extra_sobre_meta,
            $dias_habiles_mes,
            $dias_con_registro,
            $porcentaje_cobertura,
            $meta_alcanzada ? 1 : 0,
            max(0, $horas_faltantes),
            $user_id,
            $mes_num,
            $anio_num
        ]);
    }
}
echo "Historial generado para $mes\n";
echo "✅ Horas extras calculadas y almacenadas para todos los usuarios\n";
echo "🎯 Historial de metas alcanzadas guardado exitosamente\n";
echo "📊 Se procesaron " . count($usuarios) . " usuarios\n";

// Mostrar resumen de metas
$stmt_resumen = $pdo->prepare("
    SELECT 
        COUNT(*) as total_usuarios,
        SUM(CASE WHEN meta_alcanzada = 1 THEN 1 ELSE 0 END) as metas_alcanzadas,
        SUM(CASE WHEN meta_alcanzada = 0 THEN 1 ELSE 0 END) as metas_no_alcanzadas
    FROM historial_metas_alcanzadas 
    WHERE mes = ? AND anio = ?
");
$stmt_resumen->execute([$mes_num, $anio_num]);
$resumen = $stmt_resumen->fetch(PDO::FETCH_ASSOC);

if ($resumen) {
    $porcentaje_exito = ($resumen['total_usuarios'] > 0) ? 
        round(($resumen['metas_alcanzadas'] / $resumen['total_usuarios']) * 100, 1) : 0;
    
    echo "📈 Resumen de metas para $mes_num/$anio_num:\n";
    echo "   - Total usuarios: " . $resumen['total_usuarios'] . "\n";
    echo "   - Metas alcanzadas: " . $resumen['metas_alcanzadas'] . "\n";
    echo "   - Metas no alcanzadas: " . $resumen['metas_no_alcanzadas'] . "\n";
    echo "   - Porcentaje de éxito: " . $porcentaje_exito . "%\n";
}
?>
