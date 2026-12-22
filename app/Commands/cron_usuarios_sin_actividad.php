<?php
$basePath = dirname(__FILE__);

// Cambiar al directorio del script para que funcione desde cron
chdir(dirname(__DIR__, 2));

/**
 * Script de Cron Job para Usuarios Sin Actividad
 * Ejecutar Lunes a Viernes a las 9:00 PM para detectar usuarios sin actividad del día
 * 
 * Configuración del cron job:
 * 0 21 * * 1-5 /usr/bin/php /ruta/al/proyecto/cron_usuarios_sin_actividad.php
 * 
 * Esto ejecutará el script de Lunes a Viernes a las 9:00 PM
 */

// Configuración de zona horaria
date_default_timezone_set('America/Asuncion');

// Cargar configuración de base de datos
require_once 'includes/db.php';

// Cargar servicio de email
if (file_exists('includes/email_service.php')) {
    require_once 'includes/email_service.php';
}

// Emails de destino fijos - Solo bramirez
$emails_destino = [
    'contacto3@example.invalid'
];

// Log de ejecución
$log_file = 'logs/usuarios_sin_actividad_' . date('Y-m-d') . '.log';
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

logCron("=== INICIO PROCESAMIENTO USUARIOS SIN ACTIVIDAD ===");

try {
    // NOTA: Restricción de días laborales DESHABILITADA para pruebas
    // Verificar que es un día laboral (Lunes a Viernes)
    /*
    $dia_semana = date('N'); // 1=Lunes, 7=Domingo
    if ($dia_semana > 5) {
        logCron("Hoy es fin de semana. No se procesan notificaciones.");
        exit(0);
    }
    */
    
    logCron("PROCESANDO CUALQUIER DÍA (restricción de días laborales deshabilitada para pruebas)");
    
    // 1. Obtener usuarios que NO registraron actividad hoy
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
        logCron("Todos los usuarios registraron actividad hoy. No se envían notificaciones.");
        exit(0);
    }
    
    // 2. Crear notificación en dashboard para admin y agente
    logCron("Creando notificación en dashboard para admin/agente...");
    
    $titulo = "Usuarios Sin Actividad - " . date('d/m/Y');
    $mensaje = "Se detectaron " . count($usuarios_sin_actividad) . " usuarios que no registraron actividad hoy.";
    
    // Datos adicionales para la notificación
    $datos_adicionales = json_encode([
        'usuarios_sin_actividad' => $usuarios_sin_actividad,
        'fecha' => date('Y-m-d'),
        'total_usuarios' => count($usuarios_sin_actividad)
    ]);
    
    // Obtener usuarios con rol admin y agente - Simplificado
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
    
    // 3. Enviar email a los correos específicos
    logCron("Enviando emails a correos específicos...");
    
    if (class_exists('EmailService')) {
        try {
            $emailService = new EmailService();
            
            $usuarios_email = array_map(static fn (array $usuario): array => [
                'nombre' => (string) $usuario['nombre_usuario'],
                'departamento' => (string) ($usuario['departamento'] ?: 'Sin departamento'),
            ], $usuarios_sin_actividad);
            
            // Enviar a cada email de destino
            foreach ($emails_destino as $email) {
                try {
                    $emailService->enviarEmailCorporativo(
                        $email,
                        'Administrador', // Nombre genérico para el email
                        'Reporte diario: usuarios sin actividad - ' . date('d/m/Y'),
                        'reportes/usuarios-sin-actividad',
                        [
                            'fecha' => date('d/m/Y'),
                            'usuarios' => $usuarios_email,
                        ]
                    );
                    
                    logCron("Email enviado exitosamente a: " . $email);
                    
                } catch (Exception $e) {
                    logCron("Error enviando email a " . $email . ": " . $e->getMessage());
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
 * Generar contenido HTML para email de usuarios sin actividad
 */
function generarEmailUsuariosSinActividadHTML($usuarios_lista_html, $total_usuarios) {
    $fecha = date('d/m/Y');
    $dia_semana = date('l');
    $hora_envio = date('H:i');
    
    $html = '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reporte de Usuarios Sin Actividad</title>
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
            .summary {
                background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
                padding: 25px;
                border-radius: 10px;
                margin-bottom: 30px;
                border-left: 5px solid #eb9326;
            }
            .summary h2 {
                margin-top: 0;
                color: #002884;
                font-size: 1.8em;
            }
            .stats {
                display: flex;
                justify-content: space-around;
                margin: 20px 0;
                text-align: center;
                gap: 20px;
            }
            .stat {
                background: white;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                min-width: 120px;
                flex: 1;
            }
            .stat-number {
                font-size: 2em;
                font-weight: bold;
                color: #002884;
            }
            .stat-label {
                font-size: 0.9em;
                color: #666;
                margin-top: 8px;
            }
            .users-table {
                width: 100%;
                border-collapse: collapse;
                margin: 15px 0;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
            .users-table th {
                background: #002884;
                color: white;
                padding: 15px 12px;
                text-align: left;
                font-weight: 600;
            }
            .users-table td {
                padding: 15px 12px;
                border-bottom: 1px solid #f0f0f0;
            }
            .users-table tr:nth-child(even) {
                background-color: #f8f9fa;
            }
            .users-table tr:hover {
                background-color: #e9ecef;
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
            .alert {
                background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
                border: 1px solid #00afd3;
                color: #002884;
                padding: 20px;
                border-radius: 10px;
                margin: 20px 0;
                border-left: 5px solid #00afd3;
            }
            .emoji {
                font-size: 1.2em;
                margin-right: 8px;
            }
            @media (max-width: 600px) {
                .stats {
                    flex-direction: column;
                    gap: 15px;
                }
                .stat {
                    min-width: auto;
                }
                .users-table {
                    font-size: 14px;
                }
                .users-table th,
                .users-table td {
                    padding: 10px 8px;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1><span class="emoji">🚨</span>Reporte de Usuarios Sin Actividad</h1>
                <p>Russell Bedford Paraguay</p>
            </div>
            
            <div class="content">
                <div class="summary">
                    <h2><span class="emoji">📊</span>Resumen del Día</h2>
                    <p>Se ha detectado que <strong>' . $total_usuarios . ' usuarios</strong> no registraron actividad el día <strong>' . $fecha . '</strong> (' . $dia_semana . ').</p>
                    
                    <div class="stats">
                        <div class="stat">
                            <div class="stat-number">' . $total_usuarios . '</div>
                            <div class="stat-label">Usuarios Sin Actividad</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">' . $fecha . '</div>
                            <div class="stat-label">Fecha</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">' . $hora_envio . '</div>
                            <div class="stat-label">Hora de Reporte</div>
                        </div>
                    </div>
                </div>
                
                <div class="section">
                    <h3><span class="emoji">👥</span>Lista de Usuarios Sin Actividad</h3>
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre del Usuario</th>
                                <th>Email</th>
                                <th>Departamento</th>
                            </tr>
                        </thead>
                        <tbody>
                            ' . $usuarios_lista_html . '
                        </tbody>
                    </table>
                </div>
                
              
            </div>
            
            <div class="footer">
                <p><strong>Russell Bedford Paraguay</strong></p>
                <p>Este reporte se genera automáticamente todos los días laborales a las 9:00 PM</p>
                <p>Para consultas, contactar al administrador del sistema</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

/**
 * Generar contenido de texto para email de usuarios sin actividad
 */
function generarEmailUsuariosSinActividadTexto($usuarios_lista_texto, $total_usuarios) {
    $fecha = date('d/m/Y');
    $dia_semana = date('l');
    $hora_envio = date('H:i');
    
    $texto = "REPORTE DIARIO: USUARIOS SIN ACTIVIDAD\n";
    $texto .= "Russell Bedford Paraguay - $fecha\n\n";
    $texto .= "RESUMEN:\n";
    $texto .= "Se detectaron $total_usuarios usuarios que no registraron actividad hoy.\n\n";
    $texto .= "FECHA: $fecha ($dia_semana)\n";
    $texto .= "HORA DE REPORTE: $hora_envio\n\n";
    $texto .= "LISTA DE USUARIOS SIN ACTIVIDAD:\n";
    $texto .= $usuarios_lista_texto . "\n";
    $texto .= "ACCIÓN REQUERIDA:\n";
    $texto .= "Por favor, contactar a estos usuarios para verificar el motivo de la falta de registro de actividades y brindar el apoyo necesario.\n\n";
    $texto .= "---\n";
    $texto .= "Russell Bedford Paraguay\n";
    $texto .= "Este reporte se genera automáticamente todos los días laborales a las 9:00 PM\n";
    $texto .= "Para consultas, contactar al administrador del sistema\n";
    
    return $texto;
}

// Información del sistema
logCron("Memoria utilizada: " . round(memory_get_peak_usage(true) / 1024 / 1024, 2) . " MB");
logCron("Tiempo de ejecución: " . round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2) . " segundos");
?> 
