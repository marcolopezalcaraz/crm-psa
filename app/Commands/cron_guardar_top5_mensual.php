<?php
/**
 * Script para guardar automáticamente el top 5 del mes anterior
 * Este script debe ejecutarse el primer día de cada mes
 * Se puede configurar como cron job: 0 1 1 * * php /ruta/al/script/cron_guardar_top5_mensual.php
 */

require 'includes/db.php';

// Log del proceso
$log_file = 'logs/top5_mensual.log';
$log_dir = dirname($log_file);

// Crear directorio de logs si no existe
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

function writeLog($message) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}

writeLog("Iniciando proceso de guardado del top 5 mensual");

// Obtener el mes y año anterior
$mes_anterior = date('n', strtotime('first day of last month'));
$anio_anterior = date('Y', strtotime('first day of last month'));

writeLog("Procesando mes: $mes_anterior/$anio_anterior");

try {
    // Verificar si ya se guardó el top 5 para este mes
    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM top5_mensual WHERE mes = ? AND anio = ?");
    $stmt_check->execute([$mes_anterior, $anio_anterior]);
    $ya_existe = $stmt_check->fetchColumn() > 0;
    
    if ($ya_existe) {
        writeLog("El top 5 del mes $mes_anterior/$anio_anterior ya fue guardado anteriormente");
        exit(0);
    }
    
    // Obtener el top 5 del mes anterior
    $sql_top5 = "
        SELECT 
            r.user_id,
            u.name as nombre_usuario,
            SUM(TIMESTAMPDIFF(HOUR, r.hora_inicio, r.hora_fin)) as horas_totales
        FROM registros r
        JOIN users u ON r.user_id = u.id
        WHERE MONTH(r.fecha_actividad) = ?
          AND YEAR(r.fecha_actividad) = ?
          AND r.hora_inicio IS NOT NULL 
          AND r.hora_fin IS NOT NULL
        GROUP BY r.user_id, u.name
        ORDER BY horas_totales DESC
        LIMIT 5
    ";
    
    $stmt_top5 = $pdo->prepare($sql_top5);
    $stmt_top5->execute([$mes_anterior, $anio_anterior]);
    $top5_resultados = $stmt_top5->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($top5_resultados)) {
        writeLog("No se encontraron registros de horas para el mes $mes_anterior/$anio_anterior");
        exit(0);
    }
    
    writeLog("Encontrados " . count($top5_resultados) . " usuarios en el top 5");
    
    // Guardar cada usuario del top 5
    $stmt_insert = $pdo->prepare("
        INSERT INTO top5_mensual (user_id, nombre_usuario, horas_totales, posicion, mes, anio) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($top5_resultados as $index => $usuario) {
        $posicion = $index + 1;
        
        writeLog("Guardando posición $posicion: " . $usuario['nombre_usuario'] . " con " . $usuario['horas_totales'] . " horas");
        
        // Insertar en la base de datos
        $stmt_insert->execute([
            $usuario['user_id'],
            $usuario['nombre_usuario'],
            $usuario['horas_totales'],
            $posicion,
            $mes_anterior,
            $anio_anterior
        ]);
    }
    
    writeLog("Top 5 del mes $mes_anterior/$anio_anterior guardado exitosamente");
    writeLog("Proceso completado");
    
} catch (Exception $e) {
    writeLog("ERROR: " . $e->getMessage());
    exit(1);
}
?>
