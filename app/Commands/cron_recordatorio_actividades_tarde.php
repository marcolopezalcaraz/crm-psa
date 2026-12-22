<?php
$basePath = dirname(__DIR__, 2);
chdir($basePath);

// Configuración de zona horaria
date_default_timezone_set('America/Asuncion');

// Cargar configuración de base de datos
require_once $basePath . '/includes/db.php';

// Cargar servicio de email
if (file_exists($basePath . '/includes/email_service.php')) {
    require_once $basePath . '/includes/email_service.php';
}

// Log de ejecución
$log_file = $basePath . '/logs/recordatorio_actividades_tarde_' . date('Y-m-d') . '.log';
$log_dir = dirname($log_file);

if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

/**
 * Script de Cron Job para Recordatorio de Actividades - Tarde
 * Ejecutar diariamente a las 5:00 PM para recordar a usuarios que no registraron actividades
 * 
 * Configuración del cron job:
 * 0 17 * * * /usr/bin/php /ruta/al/proyecto/cron_recordatorio_actividades_tarde.php
 * 
 * Esto ejecutará el script todos los días a las 5:00 PM
 */

function logCron($mensaje) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $mensaje\n";
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}

logCron("=== INICIO RECORDATORIO DE ACTIVIDADES - TARDE ===");

try {
    // Verificar que es un día laboral (Lunes a Viernes)
    $dia_semana = date('N'); // 1=Lunes, 7=Domingo
    if ($dia_semana > 5) {
        logCron("Hoy es fin de semana. No se envían recordatorios.");
        exit(0);
    }
    
    logCron("Procesando recordatorio de actividades para el día: " . date('Y-m-d'));
    
    // 1. Obtener usuarios con rol 'usuario' que NO registraron actividad hoy
    $stmt = $pdo->prepare("
        SELECT DISTINCT 
            u.id,
            u.name as nombre_usuario,
            u.email as email_usuario,
            u.activo,
            d.nombre as departamento
        FROM users u
        LEFT JOIN departamentos d ON u.departamento_id = d.id
        WHERE u.activo = 1 
        AND u.rol = 'usuario'
        AND u.id NOT IN (
            SELECT DISTINCT user_id 
            FROM registros 
            WHERE DATE(fecha_actividad) = CURDATE()
        )
        ORDER BY u.name ASC
    ");
    
    $stmt->execute();
    $usuarios_sin_actividad = $stmt->fetchAll();
    
    logCron("Encontrados " . count($usuarios_sin_actividad) . " usuarios sin actividad hoy");
    
    if (empty($usuarios_sin_actividad)) {
        logCron("Todos los usuarios registraron actividad hoy. No se envían recordatorios.");
        exit(0);
    }
    
    // 2. Enviar email de recordatorio a cada usuario sin actividad
    logCron("Enviando emails de recordatorio...");
    
    if (class_exists('EmailService')) {
        try {
            $emailService = new EmailService();
            
            // Enviar email a cada usuario sin actividad
            foreach ($usuarios_sin_actividad as $usuario) {
                try {
                    $emailService->enviarEmailCorporativo(
                        $usuario['email_usuario'],
                        $usuario['nombre_usuario'],
                        'Recordatorio: registre sus actividades del día - ' . date('d/m/Y'),
                        'actividades/recordatorio-diario',
                        [
                            'nombre' => $usuario['nombre_usuario'],
                            'fecha' => date('d/m/Y'),
                            'departamento' => $usuario['departamento'] ?: 'Sin departamento',
                            'url' => rtrim(CRM_PUBLIC_URL, '/') . '/perfil',
                        ]
                    );
                    
                    logCron("Email de recordatorio enviado exitosamente a: " . $usuario['email_usuario']);
                    
                } catch (Exception $e) {
                    logCron("Error enviando email de recordatorio a " . $usuario['email_usuario'] . ": " . $e->getMessage());
                }
            }
            
        } catch (Exception $e) {
            logCron("Error en el servicio de email: " . $e->getMessage());
        }
    } else {
        logCron("Servicio de email no disponible");
    }
    
    logCron("=== PROCESAMIENTO COMPLETADO EXITOSAMENTE ===");
    
} catch (Exception $e) {
    logCron("ERROR CRÍTICO: " . $e->getMessage());
    logCron("=== PROCESAMIENTO FALLÓ ===");
}

/**
 * Generar contenido HTML para email de recordatorio tarde
 */
function generarEmailRecordatorioTardeHTML($usuario) {
    $fecha = date('d/m/Y');
    $dia_semana = date('l');
    $hora_actual = date('H:i');
    
    $html = '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Recordatorio: Registra tus Actividades</title>
        <style>
            body {
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 900px;
                margin: 0 auto;
                padding: 20px;
                background: linear-gradient(135deg, #f4f4f4 0%, #e8e8e8 100%);
            }
            .container {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                overflow: hidden;
            }
            .header {
                background: linear-gradient(135deg, #002884 0%, #252951 100%);
                color: white;
                padding: 30px;
                text-align: center;
                border-radius: 15px 15px 0 0;
            }
            .header h1 {
                margin: 0;
                font-size: 2.5em;
                font-weight: 300;
            }
            .header p {
                margin: 10px 0 0 0;
                font-size: 1.2em;
                opacity: 0.9;
            }
            .content {
                padding: 30px;
            }
            .section {
                margin-bottom: 40px;
            }
            .section h3 {
                color: #002884;
                font-size: 1.5em;
                margin-bottom: 20px;
                padding-bottom: 10px;
                border-bottom: 2px solid #e9ecef;
            }
            .reminder {
                background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
                border: 1px solid #eb9326;
                color: #002884;
                padding: 25px;
                border-radius: 10px;
                margin: 20px 0;
                border-left: 5px solid #eb9326;
            }
            .reminder h4 {
                margin-top: 0;
                color: #002884;
                font-size: 1.8em;
            }
            .user-info {
                background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
                border: 1px solid #00afd3;
                color: #002884;
                padding: 25px;
                border-radius: 10px;
                margin: 20px 0;
                border-left: 5px solid #00afd3;
            }
            .user-info h4 {
                margin-top: 0;
                color: #002884;
                font-size: 1.6em;
            }
            .time-info {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 10px;
                margin: 20px 0;
                border-left: 4px solid #252951;
            }
            .time-info h4 {
                margin-top: 0;
                color: #252951;
                font-size: 1.4em;
            }
            .action-required {
                background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                border: 1px solid #28a745;
                color: #155724;
                padding: 25px;
                border-radius: 10px;
                margin: 20px 0;
                border-left: 5px solid #28a745;
            }
            .action-required h4 {
                margin-top: 0;
                color: #155724;
                font-size: 1.6em;
            }
            .footer {
                background: #f8f9fa;
                padding: 20px;
                text-align: center;
                border-top: 1px solid #e9ecef;
            }
            .footer p {
                margin: 5px 0;
                color: #666;
                font-size: 0.9em;
            }
            .emoji {
                font-size: 1.2em;
                margin-right: 8px;
            }
            .btn {
                display: inline-block;
                background: linear-gradient(135deg, #002884 0%, #252951 100%);
                color: white;
                padding: 12px 24px;
                text-decoration: none;
                border-radius: 8px;
                font-weight: 600;
                margin: 10px 5px;
                transition: all 0.3s ease;
            }
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            }
            @media (max-width: 600px) {
                .header h1 {
                    font-size: 2em;
                }
                .content {
                    padding: 20px;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1><span class="emoji">⏰</span>Recordatorio de Actividades</h1>
                <p>Russell Bedford Paraguay</p>
            </div>
            
            <div class="content">
                <div class="reminder">
                    <h4><span class="emoji">📝</span>Recordatorio Importante</h4>
                    <p>Hemos detectado que <strong>aún no has registrado ninguna actividad</strong> para el día de hoy.</p>
                </div>
                
                <div class="user-info">
                    <h4><span class="emoji">👤</span>Información del Usuario</h4>
                    <p><strong>Nombre:</strong> ' . htmlspecialchars($usuario['nombre_usuario']) . '</p>
                    <p><strong>Email:</strong> ' . htmlspecialchars($usuario['email_usuario']) . '</p>
                    <p><strong>Departamento:</strong> ' . htmlspecialchars($usuario['departamento'] ?: 'Sin departamento') . '</p>
                </div>
                
                <div class="time-info">
                    <h4><span class="emoji">🕔</span>Información de Tiempo</h4>
                    <p><strong>Fecha:</strong> ' . $fecha . ' (' . $dia_semana . ')</p>
                    <p><strong>Hora actual:</strong> ' . $hora_actual . '</p>
                    <p><strong>Recordatorio enviado:</strong> 5:00 PM</p>
                </div>
                
                <div class="action-required">
                    <h4><span class="emoji">⚡</span>Acción Requerida</h4>
                    <p>Por favor, toma las siguientes acciones:</p>
                    <ul>
                        <li>Revisa tu agenda y actividades pendientes</li>
                        <li>Registra las actividades realizadas durante el día</li>
                        <li>Si tuviste problemas técnicos, contacta al soporte</li>
                        <li>Completa tu registro antes del final del día</li>
                    </ul>
                    <p><strong>Este recordatorio se envía automáticamente todos los días a las 5:00 PM.</strong></p>
                </div>
                
                <div style="text-align: center; margin: 30px 0;">
                    <a href="' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . 'crm.example.invalid/index.php" class="btn">
                        <span class="emoji">📊</span>Ir al Dashboard
                    </a>
                </div>
            </div>
            
            <div class="footer">
                <p><strong>Russell Bedford Paraguay</strong></p>
                <p>Este recordatorio se genera automáticamente todos los días a las 5:00 PM</p>
                <p>Para consultas, contactar al administrador del sistema</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

/**
 * Generar contenido de texto para email de recordatorio tarde
 */
function generarEmailRecordatorioTardeTexto($usuario) {
    $fecha = date('d/m/Y');
    $dia_semana = date('l');
    $hora_actual = date('H:i');
    
    $texto = "RECORDATORIO: REGISTRA TUS ACTIVIDADES DEL DÍA\n";
    $texto .= "Russell Bedford Paraguay - $fecha\n\n";
    $texto .= "RECORDATORIO IMPORTANTE:\n";
    $texto .= "Hemos detectado que AÚN NO has registrado ninguna actividad para el día de hoy.\n\n";
    $texto .= "INFORMACIÓN DEL USUARIO:\n";
    $texto .= "Nombre: " . $usuario['nombre_usuario'] . "\n";
    $texto .= "Email: " . $usuario['email_usuario'] . "\n";
    $texto .= "Departamento: " . ($usuario['departamento'] ?: 'Sin departamento') . "\n\n";
    $texto .= "INFORMACIÓN DE TIEMPO:\n";
    $texto .= "Fecha: $fecha ($dia_semana)\n";
    $texto .= "Hora actual: $hora_actual\n";
    $texto .= "Recordatorio enviado: 5:00 PM\n\n";
    $texto .= "ACCIÓN REQUERIDA:\n";
    $texto .= "Por favor, toma las siguientes acciones:\n";
    $texto .= "- Revisa tu agenda y actividades pendientes\n";
    $texto .= "- Registra las actividades realizadas durante el día\n";
    $texto .= "- Si tuviste problemas técnicos, contacta al soporte\n";
    $texto .= "- Completa tu registro antes del final del día\n\n";
    $texto .= "Este recordatorio se envía automáticamente todos los días a las 5:00 PM.\n\n";
    $texto .= "---\n";
    $texto .= "Russell Bedford Paraguay\n";
    $texto .= "Para consultas, contactar al administrador del sistema\n";
    
    return $texto;
}

// Información del sistema
logCron("Memoria utilizada: " . round(memory_get_peak_usage(true) / 1024 / 1024, 2) . " MB");
logCron("Tiempo de ejecución: " . round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2) . " segundos");
?>
