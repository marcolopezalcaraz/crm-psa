<?php
$basePath = dirname(__DIR__, 2);

// Cambiar al directorio del script para que funcione desde cron
chdir($basePath);

/**
 * Reporte Automático de Actividades del Fin de Semana
 * Se ejecuta los domingos a las 23:55 para reportar actividades del sábado y domingo
 * 
 * Uso: php reporte_finde_semana.php
 * Configurar como tarea programada: domingos a las 23:55
 */

require_once $basePath . '/includes/db.php';
require_once $basePath . '/includes/email_service.php';

// Configuración del email
$destinatario = 'contacto3@example.invalid';
$asunto = 'Reporte Semanal - Actividades del Fin de Semana';

/**
 * Obtener actividades del fin de semana (sábado y domingo)
 */
function obtenerActividadesFinDeSemana() {
    global $pdo;
    
    // Obtener la fecha del domingo actual
    $domingo = date('Y-m-d', strtotime('this sunday'));
    $sabado = date('Y-m-d', strtotime('this saturday'));
    
    $sql = "
        SELECT 
            r.id,
            r.fecha_actividad,
            r.hora_inicio,
            r.hora_fin,
            ROUND(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60, 2) AS horas_trabajadas,
            0 AS horas_extras,
            r.comentario_adicional AS descripcion,
            u.name AS nombre_usuario,
            '' AS apellido_usuario,
            COALESCE(c.nombre, 'Sin cliente') AS nombre_cliente,
            COALESCE(a.descripcion, ca.titulo, 'Actividad sin especificar') AS nombre_actividad
        FROM registros r
        INNER JOIN users u ON r.user_id = u.id
        LEFT JOIN clientes c ON r.cliente_id = c.id
        LEFT JOIN actividades a ON r.actividad_id = a.id
        LEFT JOIN contratos_asignaciones ca ON ca.id = r.contrato_asignacion_id
        WHERE r.fecha_actividad IN (?, ?)
          AND r.hora_inicio IS NOT NULL
          AND r.hora_fin IS NOT NULL
        ORDER BY r.fecha_actividad, r.hora_inicio
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$sabado, $domingo]);
    
    return [
        'sabado' => $sabado,
        'domingo' => $domingo,
        'actividades' => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ];
}

/**
 * Generar contenido HTML del reporte
 */
function generarReporteHTML($datos) {
    $sabado = $datos['sabado'];
    $domingo = $datos['domingo'];
    $actividades = $datos['actividades'];
    
    if (empty($actividades)) {
        return false; // No hay actividades para reportar
    }
    
    // Calcular totales
    $total_horas = 0;
    $total_horas_extras = 0;
    $usuarios_activos = [];
    
    foreach ($actividades as $actividad) {
        $total_horas += $actividad['horas_trabajadas'];
        $total_horas_extras += $actividad['horas_extras'];
        
        $usuario = $actividad['nombre_usuario'] . ' ' . $actividad['apellido_usuario'];
        if (!in_array($usuario, $usuarios_activos)) {
            $usuarios_activos[] = $usuario;
        }
    }
    
    $html = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            .header { background-color: #324693; color: white; padding: 20px; text-align: center; }
            .summary { background-color: #f8f9fa; padding: 15px; margin: 20px 0; border-radius: 5px; }
            .stats { display: flex; justify-content: space-around; margin: 20px 0; }
            .stat-box { background-color: #00aed2; color: white; padding: 15px; border-radius: 5px; text-align: center; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #324693; color: white; }
            .weekend { background-color: #e8f4fd; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='header'>
            <h1>📊 Reporte de Actividades del Fin de Semana</h1>
            <p>Russell Bedford Paraguay</p>
        </div>
        
        <div class='summary'>
            <h2>📅 Resumen del Período</h2>
            <p><strong>Sábado:</strong> " . date('d/m/Y', strtotime($sabado)) . " (" . date('l', strtotime($sabado)) . ")</p>
            <p><strong>Domingo:</strong> " . date('d/m/Y', strtotime($domingo)) . " (" . date('l', strtotime($domingo)) . ")</p>
        </div>
        
        <div class='stats'>
            <div class='stat-box'>
                <h3>📋 Total Actividades</h3>
                <h2>" . count($actividades) . "</h2>
            </div>
            <div class='stat-box'>
                <h3>⏰ Horas Totales</h3>
                <h2>" . number_format($total_horas, 2) . "h</h2>
            </div>
            <div class='stat-box'>
                <h3>🔥 Horas Extras</h3>
                <h2>" . number_format($total_horas_extras, 2) . "h</h2>
            </div>
            <div class='stat-box'>
                <h3>👥 Usuarios Activos</h3>
                <h2>" . count($usuarios_activos) . "</h2>
            </div>
        </div>
        
        <h2>📝 Detalle de Actividades</h2>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Usuario</th>
                    <th>Cliente</th>
                    <th>Actividad</th>
                    <th>Horario</th>
                    <th>Horas</th>
                    <th>Extras</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>";
    
    foreach ($actividades as $actividad) {
        $fecha = date('d/m/Y', strtotime($actividad['fecha_actividad']));
        $dia_semana = date('l', strtotime($actividad['fecha_actividad']));
        $horario = $actividad['hora_inicio'] . ' - ' . $actividad['hora_fin'];
        $clase_fila = ($dia_semana == 'Saturday' || $dia_semana == 'Sunday') ? 'weekend' : '';
        
        $html .= "
                <tr class='$clase_fila'>
                    <td><strong>$fecha</strong><br><small>$dia_semana</small></td>
                    <td>" . $actividad['nombre_usuario'] . ' ' . $actividad['apellido_usuario'] . "</td>
                    <td>" . $actividad['nombre_cliente'] . "</td>
                    <td>" . $actividad['nombre_actividad'] . "</td>
                    <td>$horario</td>
                    <td>" . number_format($actividad['horas_trabajadas'], 2) . "h</td>
                    <td>" . number_format($actividad['horas_extras'], 2) . "h</td>
                    <td>" . ($actividad['descripcion'] ?: '-') . "</td>
                </tr>";
    }
    
    $html .= "
            </tbody>
        </table>
        
        <div class='footer'>
            <p>Este reporte se genera automáticamente los domingos a las 23:55</p>
            <p>Russell Bedford Paraguay - Sistema de Gestión de Actividades</p>
        </div>
    </body>
    </html>";
    
    return $html;
}

/**
 * Enviar email del reporte
 */
function enviarEmailReporte($html, $datos) {
    global $destinatario, $asunto;

    $actividades = [];
    $totalHoras = 0.0;
    foreach ($datos['actividades'] as $actividad) {
        $horas = (float) ($actividad['horas_trabajadas'] ?? 0);
        $totalHoras += $horas;
        $actividades[] = [
            'fecha' => date('d/m/Y', strtotime((string) $actividad['fecha_actividad'])),
            'usuario' => trim((string) ($actividad['nombre_usuario'] ?? '')),
            'cliente' => (string) ($actividad['nombre_cliente'] ?? ''),
            'actividad' => (string) ($actividad['nombre_actividad'] ?? ''),
            'horas' => number_format($horas, 1, ',', '.') . ' h',
        ];
    }

    $emailService = new EmailService();
    return $emailService->enviarEmailCorporativo(
        $destinatario,
        'Administración',
        $asunto,
        'reportes/fin-semana',
        [
            'sabado' => date('d/m/Y', strtotime((string) $datos['sabado'])),
            'domingo' => date('d/m/Y', strtotime((string) $datos['domingo'])),
            'actividades' => $actividades,
            'total_horas' => $totalHoras,
        ]
    );
}

/**
 * Función principal
 */
function main() {
    echo "🚀 Iniciando reporte de actividades del fin de semana...\n";
    echo "📅 Fecha: " . date('d/m/Y H:i:s') . "\n\n";
    
    try {
        // Obtener actividades del fin de semana
        $datos = obtenerActividadesFinDeSemana();
        
        if (empty($datos['actividades'])) {
            echo "ℹ️ No hay actividades registradas para el fin de semana\n";
            echo "📧 No se enviará email (no hay datos para reportar)\n";
            return;
        }
        
        echo "📋 Encontradas " . count($datos['actividades']) . " actividades del fin de semana\n";
        echo "📅 Sábado: " . $datos['sabado'] . "\n";
        echo "📅 Domingo: " . $datos['domingo'] . "\n\n";
        
        enviarEmailReporte('', $datos);
        
        echo "\n✅ Reporte completado exitosamente\n";
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

// Ejecutar si se llama directamente
if (php_sapi_name() === 'cli') {
    main();
} else {
    echo "Este script debe ejecutarse desde la línea de comandos";
}
?>
