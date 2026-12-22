<?php
$basePath = dirname(__DIR__, 2);

// Cambiar al directorio del script para que funcione desde cron
chdir(dirname(__DIR__, 2));


// Configuración de zona horaria
date_default_timezone_set('America/Asuncion');

// Cargar configuración de base de datos
require_once $basePath . '/includes/db.php';

// Cargar servicio de email
if (file_exists($basePath . '/includes/email_service.php')) {
    require_once $basePath . '/includes/email_service.php';
}

// Log de ejecución
$log_file = $basePath . '/logs/usuarios_sin_actividad_semanal_' . date('Y-m-d') . '.log';
$log_dir = dirname($log_file);

if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

/**
 * Script de Cron Job para Usuarios Sin Actividad Semanal
 * Ejecutar los Viernes a las 6:00 PM para detectar usuarios sin actividad durante toda la semana
 * 
 * Configuración del cron job:
 * 0 18 * * 5 /usr/bin/php /ruta/al/proyecto/cron_usuarios_sin_actividad_semanal.php
 * 
 * Esto ejecutará el script todos los Viernes a las 6:00 PM
 */

function logCron($mensaje) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $mensaje\n";
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}

logCron("=== INICIO PROCESAMIENTO USUARIOS SIN ACTIVIDAD SEMANAL ===");

try {
    // Verificar que es Viernes
    $dia_semana = date('N'); // 1=Lunes, 5=Viernes, 7=Domingo
    if ($dia_semana != 5) {
        logCron("Hoy no es Viernes. No se procesan notificaciones semanales.");
        exit(0);
    }
    
    logCron("Procesando usuarios sin actividad para la semana: " . date('Y-m-d'));
    
    // Calcular fechas de inicio y fin de la semana (Lunes a Viernes)
    $fecha_actual = date('Y-m-d');
    $dia_semana_num = date('N'); // 1=Lunes, 5=Viernes
    
    // Calcular el Lunes de esta semana
    $dias_hasta_lunes = $dia_semana_num - 1;
    $fecha_inicio_semana = date('Y-m-d', strtotime("-$dias_hasta_lunes days"));
    
    // La fecha fin es hoy (Viernes)
    $fecha_fin_semana = $fecha_actual;
    
    logCron("Período de análisis: $fecha_inicio_semana hasta $fecha_fin_semana");
    
    // 1. Obtener usuarios con rol 'usuario' que NO registraron actividad durante la semana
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
            WHERE DATE(fecha_actividad) BETWEEN ? AND ?
        )
        ORDER BY u.name ASC
    ");
    
    $stmt->execute([$fecha_inicio_semana, $fecha_fin_semana]);
    $usuarios_sin_actividad = $stmt->fetchAll();
    
    logCron("Encontrados " . count($usuarios_sin_actividad) . " usuarios sin actividad esta semana");
    
    if (empty($usuarios_sin_actividad)) {
        logCron("Todos los usuarios registraron actividad esta semana. No se envían notificaciones.");
        exit(0);
    }
    
    // 2. Crear notificación en dashboard para admin y agente
    logCron("Creando notificación en dashboard para admin/agente...");
    
    $titulo = "Usuarios Sin Actividad Semanal - " . date('d/m/Y');
    $mensaje = "Se detectaron " . count($usuarios_sin_actividad) . " usuarios que no registraron actividad durante toda la semana.";
    
    // Datos adicionales para la notificación
    $datos_adicionales = json_encode([
        'usuarios_sin_actividad' => $usuarios_sin_actividad,
        'fecha_inicio' => $fecha_inicio_semana,
        'fecha_fin' => $fecha_fin_semana,
        'total_usuarios' => count($usuarios_sin_actividad)
    ]);
    
    // Obtener usuarios con rol admin y agente
    $stmt_admin = $pdo->prepare("
        SELECT DISTINCT u.id, u.name, u.email
        FROM users u
        WHERE u.activo = 1 
        AND u.rol IN ('admin', 'agente')
        ORDER BY u.rol, u.name
    ");
    
    $stmt_admin->execute();
    $usuarios_admin_agente = $stmt_admin->fetchAll();
    
    // Crear notificación para cada admin/agente
    foreach ($usuarios_admin_agente as $admin) {
        try {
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
            
            $stmt_notif->execute([
                $titulo,
                $mensaje,
                'sistema',
                'admin-notificaciones-dashboard.php',
                $datos_adicionales,
                'alta',
                'pendiente'
            ]);
            
            $notificacion_id = $pdo->lastInsertId();
            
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
            $stmt_rel->execute([$notificacion_id, $admin['id']]);
            
            logCron("Notificación creada para admin/agente: " . $admin['name']);
            
        } catch (Exception $e) {
            logCron("Error creando notificación para " . $admin['name'] . ": " . $e->getMessage());
        }
    }
    
    // 3. Enviar email a los usuarios sin actividad (solo rol 'usuario')
    logCron("Enviando emails a usuarios sin actividad...");
    
    if (class_exists('EmailService')) {
        try {
            $emailService = new EmailService();
            
            // Enviar email a cada usuario sin actividad
            foreach ($usuarios_sin_actividad as $usuario) {
                try {
                    $emailService->enviarEmailCorporativo(
                        $usuario['email_usuario'],
                        $usuario['nombre_usuario'],
                        'Sin actividades registradas esta semana - ' . date('d/m/Y'),
                        'reportes/usuario-sin-actividad-semanal',
                        [
                            'nombre' => $usuario['nombre_usuario'],
                            'departamento' => $usuario['departamento'] ?: 'Sin departamento',
                            'desde' => date('d/m/Y', strtotime($fecha_inicio_semana)),
                            'hasta' => date('d/m/Y', strtotime($fecha_fin_semana)),
                            'url' => rtrim(CRM_PUBLIC_URL, '/') . '/perfil',
                        ]
                    );
                    
                    logCron("Email enviado exitosamente a: " . $usuario['email_usuario']);
                    
                } catch (Exception $e) {
                    logCron("Error enviando email a " . $usuario['email_usuario'] . ": " . $e->getMessage());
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
 * Generar contenido HTML para email de usuario sin actividad semanal
 */
function generarEmailUsuarioSinActividadSemanalHTML($usuario, $fecha_inicio, $fecha_fin) {
    $fecha = date('d/m/Y');
    $dia_semana = date('l');
    $hora_envio = date('H:i');
    
    // Formatear fechas para mostrar
    $fecha_inicio_formateada = date('d/m/Y', strtotime($fecha_inicio));
    $fecha_fin_formateada = date('d/m/Y', strtotime($fecha_fin));
    
    $html = '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Atención: Sin Registro de Actividades</title>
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
            .alert-warning {
                background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
                border: 1px solid #eb9326;
                color: #002884;
                padding: 25px;
                border-radius: 10px;
                margin: 20px 0;
                border-left: 5px solid #eb9326;
            }
            .alert-warning h4 {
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
            .period-info {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 10px;
                margin: 20px 0;
                border-left: 4px solid #252951;
            }
            .period-info h4 {
                margin-top: 0;
                color: #252951;
                font-size: 1.4em;
            }
            .action-required {
                background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                border: 1px solid #dc3545;
                color: #721c24;
                padding: 25px;
                border-radius: 10px;
                margin: 20px 0;
                border-left: 5px solid #dc3545;
            }
            .action-required h4 {
                margin-top: 0;
                color: #721c24;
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
                <h1><span class="emoji">⚠️</span>Atención: Sin Registro de Actividades</h1>
                <p>Russell Bedford Paraguay</p>
            </div>
            
            <div class="content">
                <div class="alert-warning">
                    <h4><span class="emoji">🚨</span>Importante</h4>
                    <p>Hemos detectado que <strong>no has registrado ninguna actividad</strong> durante toda la semana laboral.</p>
                </div>
                
                <div class="user-info">
                    <h4><span class="emoji">👤</span>Información del Usuario</h4>
                    <p><strong>Nombre:</strong> ' . htmlspecialchars($usuario['nombre_usuario']) . '</p>
                    <p><strong>Email:</strong> ' . htmlspecialchars($usuario['email_usuario']) . '</p>
                    <p><strong>Departamento:</strong> ' . htmlspecialchars($usuario['departamento'] ?: 'Sin departamento') . '</p>
                </div>
                
                <div class="period-info">
                    <h4><span class="emoji">📅</span>Período de Análisis</h4>
                    <p><strong>Desde:</strong> ' . $fecha_inicio_formateada . ' (Lunes)</p>
                    <p><strong>Hasta:</strong> ' . $fecha_fin_formateada . ' (Viernes)</p>
                    <p><strong>Duración:</strong> 5 días laborales</p>
                </div>
                
                <div class="action-required">
                    <h4><span class="emoji">⚡</span>Acción Requerida</h4>
                    <p>Por favor, toma las siguientes acciones:</p>
                    <ul>
                        <li>Revisa tu agenda y actividades pendientes</li>
                        <li>Registra las actividades realizadas durante la semana</li>
                        <li>Si tuviste problemas técnicos, contacta al soporte</li>
                        <li>Planifica las actividades para la próxima semana</li>
                    </ul>
                    <p><strong>Este reporte se genera automáticamente todos los viernes a las 5:00 PM.</strong></p>
                </div>
                
                <div style="text-align: center; margin: 30px 0;">
                    <a href="' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . 'crm.example.invalid/index.php" class="btn">
                        <span class="emoji">📊</span>Ir al Dashboard
                    </a>
                </div>
            </div>
            
            <div class="footer">
                <p><strong>Russell Bedford Paraguay</strong></p>
                <p>Este reporte se genera automáticamente todos los viernes a las 5:00 PM</p>
                <p>Para consultas, contactar al administrador del sistema</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

/**
 * Generar contenido de texto para email de usuario sin actividad semanal
 */
function generarEmailUsuarioSinActividadSemanalTexto($usuario, $fecha_inicio, $fecha_fin) {
    $fecha = date('d/m/Y');
    $dia_semana = date('l');
    $hora_envio = date('H:i');
    
    // Formatear fechas para mostrar
    $fecha_inicio_formateada = date('d/m/Y', strtotime($fecha_inicio));
    $fecha_fin_formateada = date('d/m/Y', strtotime($fecha_fin));
    
    $texto = "ATENCIÓN: SIN REGISTRO DE ACTIVIDADES ESTA SEMANA\n";
    $texto .= "Russell Bedford Paraguay - $fecha\n\n";
    $texto .= "IMPORTANTE:\n";
    $texto .= "Hemos detectado que NO has registrado ninguna actividad durante toda la semana laboral.\n\n";
    $texto .= "INFORMACIÓN DEL USUARIO:\n";
    $texto .= "Nombre: " . $usuario['nombre_usuario'] . "\n";
    $texto .= "Email: " . $usuario['email_usuario'] . "\n";
    $texto .= "Departamento: " . ($usuario['departamento'] ?: 'Sin departamento') . "\n\n";
    $texto .= "PERÍODO DE ANÁLISIS:\n";
    $texto .= "Desde: $fecha_inicio_formateada (Lunes)\n";
    $texto .= "Hasta: $fecha_fin_formateada (Viernes)\n";
    $texto .= "Duración: 5 días laborales\n\n";
    $texto .= "ACCIÓN REQUERIDA:\n";
    $texto .= "Por favor, toma las siguientes acciones:\n";
    $texto .= "- Revisa tu agenda y actividades pendientes\n";
    $texto .= "- Registra las actividades realizadas durante la semana\n";
    $texto .= "- Si tuviste problemas técnicos, contacta al soporte\n";
    $texto .= "- Planifica las actividades para la próxima semana\n\n";
    $texto .= "Este reporte se genera automáticamente todos los viernes a las 5:00 PM.\n\n";
    $texto .= "---\n";
    $texto .= "Russell Bedford Paraguay\n";
    $texto .= "Para consultas, contactar al administrador del sistema\n";
    
    return $texto;
}

// Información del sistema
logCron("Memoria utilizada: " . round(memory_get_peak_usage(true) / 1024 / 1024, 2) . " MB");
logCron("Tiempo de ejecución: " . round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2) . " segundos");
?>
