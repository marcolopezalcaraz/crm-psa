<?php
/**
 * Script de Cron Job para Notificaciones
 * Ejecutar diariamente para procesar recordatorios y enviar notificaciones
 * 
 * Configuración del cron job:
 * 0 8 * * * /usr/bin/php /ruta/al/proyecto/cron_notificaciones.php
 * 
 * Esto ejecutará el script todos los días a las 8:00 AM
 */

// Configuración de zona horaria
date_default_timezone_set('America/Asuncion');

// Cargar configuración de base de datos
require_once 'includes/db.php';

// Cargar servicio de email
if (file_exists('includes/email_service.php')) {
    require_once 'includes/email_service.php';
}

// Log de ejecución
$log_file = 'logs/cron_' . date('Y-m-d') . '.log';
$log_dir = dirname($log_file);

if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

function logCron($mensaje) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $mensaje\n";
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}

logCron("=== INICIO PROCESAMIENTO DE NOTIFICACIONES ===");

try {
    // 1. Procesar recordatorios de actividades
    logCron("Procesando recordatorios de actividades...");
    
    $stmt = $pdo->prepare("
        SELECT 
            a.id,
            ta.nombre AS titulo,
            a.notas AS descripcion,
            a.recordatorio_fecha,
            TIME(a.fecha_hora) AS recordatorio_hora,
            a.user_id,
            u.name as nombre_usuario,
            u.email as email_usuario,
            c.nombre as nombre_cliente
        FROM crm_actividades a
        LEFT JOIN crm_tipos_actividad ta ON a.tipo_actividad_id = ta.id
        LEFT JOIN users u ON a.user_id = u.id
        LEFT JOIN clientes c ON a.cliente_id = c.id
        WHERE a.recordatorio_fecha = CURDATE()
        AND a.recordatorio_enviado = FALSE
    ");
    
    $stmt->execute();
    $recordatorios = $stmt->fetchAll();
    
    logCron("Encontrados " . count($recordatorios) . " recordatorios para hoy");
    
    foreach ($recordatorios as $recordatorio) {
        try {
            // Crear notificación en la base de datos
            $stmt_notif = $pdo->prepare("
                INSERT INTO notificaciones (
                    titulo, 
                    mensaje, 
                    tipo, 
                    url_destino,
                    datos_adicionales,
                    prioridad,
                    estado,
                    fecha_creacion
                ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $titulo = "Recordatorio de Actividad";
            $mensaje = "Tienes una actividad programada para hoy: " . $recordatorio['titulo'];
            $url_destino = "/actividades/crm/editar?id=" . $recordatorio['id'];
            $datos_adicionales = json_encode([
                'id_actividad' => $recordatorio['id'],
                'cliente' => $recordatorio['nombre_cliente'],
                'hora' => $recordatorio['recordatorio_hora'],
                'user_id' => $recordatorio['user_id']
            ]);
            
            $stmt_notif->execute([
                $titulo,
                $mensaje,
                'recordatorio',
                $url_destino,
                $datos_adicionales,
                'media',
                'pendiente'
            ]);
            
            $id_notificacion = $pdo->lastInsertId();
            
            // Crear relación con el usuario
            $stmt_rel = $pdo->prepare("
                INSERT INTO notificaciones_usuarios (
                    notificacion_id, 
                    user_id, 
                    leida,
                    email_enviado,
                    created_at
                ) VALUES (?, ?, 0, 0, NOW())
            ");
            $stmt_rel->execute([$id_notificacion, $recordatorio['user_id']]);
            
            // Marcar recordatorio como enviado
            $stmt_update = $pdo->prepare("
                UPDATE crm_actividades 
                SET recordatorio_enviado = TRUE 
                WHERE id = ?
            ");
            $stmt_update->execute([$recordatorio['id']]);
            
            // NOTA: EMAILS DESHABILITADOS - Solo se crean notificaciones en dashboard
            // Los emails de recordatorios se manejan por separado para evitar duplicados
            /*
            // Enviar email si el usuario tiene habilitadas las notificaciones por email
            if (class_exists('EmailService') && $recordatorio['email_usuario']) {
                try {
                    $emailService = new EmailService();
                    
                    $variables = [
                        'nombre_usuario' => $recordatorio['nombre_usuario'],
                        'titulo_actividad' => $recordatorio['titulo'],
                        'descripcion_actividad' => $recordatorio['descripcion'],
                        'cliente' => $recordatorio['nombre_cliente'],
                        'fecha' => date('d/m/Y'),
                        'hora' => $recordatorio['recordatorio_hora'] ?: 'No especificada'
                    ];
                    
                    $emailService->enviarEmailPlantilla(
                        $recordatorio['email_usuario'],
                        $recordatorio['nombre_usuario'],
                        'recordatorio_actividad',
                        $variables
                    );
                    
                    logCron("Email enviado a: " . $recordatorio['email_usuario']);
                    
                } catch (Exception $e) {
                    logCron("Error enviando email: " . $e->getMessage());
                }
            }
            */
            
            logCron("Notificación creada para actividad ID: " . $recordatorio['id'] . " (SIN email)");
            
        } catch (Exception $e) {
            logCron("Error procesando recordatorio ID " . $recordatorio['id'] . ": " . $e->getMessage());
        }
    }
    
    // 2. Procesar notificaciones pendientes de envío
    logCron("Procesando notificaciones pendientes...");
    
    $stmt = $pdo->prepare("
        SELECT 
            n.id,
            n.titulo,
            n.mensaje,
            n.tipo,
            nu.user_id,
            n.datos_adicionales,
            u.name as nombre_usuario,
            u.email as email_usuario
        FROM notificaciones n
        JOIN notificaciones_usuarios nu ON n.id = nu.notificacion_id
        LEFT JOIN users u ON nu.user_id = u.id
        WHERE n.estado = 'pendiente'
        AND n.fecha_creacion >= DATE_SUB(NOW(), INTERVAL 1 DAY)
    ");
    
    $stmt->execute();
    $notificaciones_pendientes = $stmt->fetchAll();
    
    logCron("Encontradas " . count($notificaciones_pendientes) . " notificaciones pendientes");
    
    foreach ($notificaciones_pendientes as $notif) {
        try {
            // NOTA: EMAILS DESHABILITADOS - Solo se procesan notificaciones en dashboard
            // Los emails se manejan por separado para evitar duplicados con otros cron jobs
            /*
            // Verificar si el usuario tiene habilitadas las notificaciones por email
            $stmt_config = $pdo->prepare("
                SELECT email_activo 
                FROM configuracion_notificaciones 
                WHERE user_id = ?
            ");
            $stmt_config->execute([$notif['user_id']]);
            $config = $stmt_config->fetch();
            
            if ($config && $config['email_activo'] && $notif['email_usuario']) {
                if (class_exists('EmailService')) {
                    try {
                        $emailService = new EmailService();
                        
                        $variables = [
                            'nombre_usuario' => $notif['nombre_usuario'],
                            'titulo' => $notif['titulo'],
                            'mensaje' => $notif['mensaje']
                        ];
                        
                        $emailService->enviarEmailPlantilla(
                            $notif['email_usuario'],
                            $notif['nombre_usuario'],
                            'notificacion_general',
                            $variables
                        );
                        
                        // Marcar como enviada
                        $stmt_update = $pdo->prepare("
                            UPDATE notificaciones 
                            SET estado = 'enviada', fecha_envio = NOW() 
                            WHERE id = ?
                        ");
                        $stmt_update->execute([$notif['id']]);
                        
                        logCron("Notificación enviada por email: " . $notif['id']);
                        
                    } catch (Exception $e) {
                        logCron("Error enviando notificación por email: " . $e->getMessage());
                    }
                }
            }
            */
            
            logCron("Notificación procesada ID: " . $notif['id'] . " (SIN email)");
            
        } catch (Exception $e) {
            logCron("Error procesando notificación ID " . $notif['id'] . ": " . $e->getMessage());
        }
    }
    
    // 3. Limpiar notificaciones antiguas (más de 30 días)
    logCron("Limpiando notificaciones antiguas...");
    
    $stmt = $pdo->prepare("
        DELETE FROM notificaciones_usuarios
        WHERE leida = TRUE
        AND fecha_lectura < DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
    $stmt->execute();
    $notificaciones_eliminadas = $stmt->rowCount();
    logCron("Eliminadas " . $notificaciones_eliminadas . " notificaciones_usuarios antiguas");
    
    logCron("=== PROCESAMIENTO COMPLETADO EXITOSAMENTE ===");
    logCron("NOTA: Los emails han sido deshabilitados para evitar duplicados");
    logCron("Las notificaciones se crean solo en el dashboard del sistema");
    
} catch (Exception $e) {
    logCron("ERROR CRÍTICO: " . $e->getMessage());
    logCron("=== PROCESAMIENTO FALLÓ ===");
}

// Información del sistema
logCron("Memoria utilizada: " . round(memory_get_peak_usage(true) / 1024 / 1024, 2) . " MB");
logCron("Tiempo de ejecución: " . round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2) . " segundos");
