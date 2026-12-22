<?php
/**
 * Script para generar métricas globales mensuales
 * Calcula totales de horas, actividades y clientes del sistema
 * Se ejecuta diariamente para mantener métricas del mes actual actualizadas
 * Uso: php generar_metricas_globales.php [mes=YYYY-MM]
 */

require 'includes/db.php';

// Mes a procesar (por defecto el mes actual)
$mes = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m');

echo "Generando métricas globales para: $mes\n";
echo "=====================================\n";

try {
    // 1. Total de horas del mes (global)
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(TIMESTAMPDIFF(HOUR, hora_inicio, hora_fin)), 0) as total_horas
        FROM registros 
        WHERE DATE_FORMAT(fecha_actividad, '%Y-%m') = ?
        AND hora_inicio IS NOT NULL AND hora_fin IS NOT NULL
    ");
    $stmt->execute([$mes]);
    $total_horas_mes = $stmt->fetchColumn();

    // 2. Total de actividades del mes (global)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_actividades
        FROM registros 
        WHERE DATE_FORMAT(fecha_actividad, '%Y-%m') = ?
    ");
    $stmt->execute([$mes]);
    $total_actividades_mes = $stmt->fetchColumn();

    // 3. Total de clientes únicos del mes (global)
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT cliente_id) as total_clientes
        FROM registros 
        WHERE DATE_FORMAT(fecha_actividad, '%Y-%m') = ?
        AND cliente_id IS NOT NULL
    ");
    $stmt->execute([$mes]);
    $total_clientes_mes = $stmt->fetchColumn();

    // 4. Total de usuarios activos en el mes
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT user_id) as total_usuarios
        FROM registros 
        WHERE DATE_FORMAT(fecha_actividad, '%Y-%m') = ?
    ");
    $stmt->execute([$mes]);
    $total_usuarios_activos = $stmt->fetchColumn();

    // 5. Calcular promedios por usuario
    $promedio_horas_usuario = $total_usuarios_activos > 0 ? round($total_horas_mes / $total_usuarios_activos, 2) : 0;
    $promedio_actividades_usuario = $total_usuarios_activos > 0 ? round($total_actividades_mes / $total_usuarios_activos, 2) : 0;

    // 6. Insertar o actualizar en la tabla
    $stmt = $pdo->prepare("
        INSERT INTO historial_metricas_globales 
        (mes, total_horas_mes, total_actividades_mes, total_clientes_mes, 
         total_usuarios_activos, promedio_horas_usuario, promedio_actividades_usuario)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        total_horas_mes = VALUES(total_horas_mes),
        total_actividades_mes = VALUES(total_actividades_mes),
        total_clientes_mes = VALUES(total_clientes_mes),
        total_usuarios_activos = VALUES(total_usuarios_activos),
        promedio_horas_usuario = VALUES(promedio_horas_usuario),
        promedio_actividades_usuario = VALUES(promedio_actividades_usuario)
    ");

    $stmt->execute([
        $mes, $total_horas_mes, $total_actividades_mes, $total_clientes_mes,
        $total_usuarios_activos, $promedio_horas_usuario, $promedio_actividades_usuario
    ]);

    // 7. Mostrar resultados
    echo "✅ Métricas generadas exitosamente:\n";
    echo "   • Total horas: $total_horas_mes\n";
    echo "   • Total actividades: $total_actividades_mes\n";
    echo "   • Total clientes únicos: $total_clientes_mes\n";
    echo "   • Usuarios activos: $total_usuarios_activos\n";
    echo "   • Promedio horas/usuario: $promedio_horas_usuario\n";
    echo "   • Promedio actividades/usuario: $promedio_actividades_usuario\n";
    echo "\n📊 Datos guardados en historial_metricas_globales\n";

    // 8. Mostrar comparativo con mes anterior si existe
    $stmt = $pdo->prepare("
        SELECT 
            h1.mes as mes_actual,
            h1.total_horas_mes as horas_actual,
            h2.mes as mes_anterior,
            h2.total_horas_mes as horas_anterior
        FROM historial_metricas_globales h1
        LEFT JOIN historial_metricas_globales h2 ON h2.mes = DATE_FORMAT(DATE_SUB(STR_TO_DATE(h1.mes, '%Y-%m'), INTERVAL 1 MONTH), '%Y-%m')
        WHERE h1.mes = ?
    ");
    $stmt->execute([$mes]);
    $comparativo = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($comparativo && $comparativo['horas_anterior'] > 0) {
        $variacion = round((($comparativo['horas_actual'] - $comparativo['horas_anterior']) / $comparativo['horas_anterior']) * 100, 2);
        $tendencia = $variacion >= 0 ? "📈" : "📉";
        echo "\n🔄 Comparativo con mes anterior:\n";
        echo "   $tendencia Variación en horas: $variacion%\n";
        echo "   Mes anterior: {$comparativo['horas_anterior']} horas\n";
        echo "   Mes actual: {$comparativo['horas_actual']} horas\n";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n✅ Proceso completado exitosamente!\n";
?> 