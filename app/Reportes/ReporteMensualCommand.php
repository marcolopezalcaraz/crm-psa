<?php
$basePath = dirname(__DIR__, 2);

// Cambiar al directorio del script para que funcione desde cron
chdir($basePath);
/**
 * Script para enviar reportes mensuales de actividades a todos los usuarios
 * 
 * Este script debe ejecutarse mensualmente para enviar reportes de actividad
 * a todos los usuarios activos del sistema.
 */

require 'includes/db.php';
require 'includes/email_service.php';

// Configuración
$mes = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m', strtotime('last month'));

echo "Iniciando envío de reportes mensuales para $mes\n";

// Obtener todos los usuarios activos
$stmt = $pdo->query("SELECT id, name, email FROM users WHERE activo = 1");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($usuarios)) {
    echo "No se encontraron usuarios activos.\n";
    exit;
}

$emailService = new EmailService();
$enviados = 0;
$errores = 0;

foreach ($usuarios as $usuario) {
    try {
        // Obtener datos del historial de actividad
        $stmt = $pdo->prepare("
            SELECT * FROM historial_dashboard_agente 
            WHERE usuario_id = ? AND mes = ?
        ");
        $stmt->execute([$usuario['id'], $mes]);
        $historial = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$historial) {
            echo "No hay datos de actividad para {$usuario['name']} en $mes\n";
            continue;
        }
        
        // Obtener datos del historial de metas
        $mes_num = (int)substr($mes, 5, 2); // Extraer mes del formato Y-m
        $anio_num = (int)substr($mes, 0, 4); // Extraer año del formato Y-m
        
        $stmt_metas = $pdo->prepare("
            SELECT * FROM historial_metas_alcanzadas 
            WHERE user_id = ? AND mes = ? AND anio = ?
        ");
        $stmt_metas->execute([$usuario['id'], $mes_num, $anio_num]);
        $historial_metas = $stmt_metas->fetch(PDO::FETCH_ASSOC);
        
        // Decodificar datos JSON de actividad
        $top_actividades = json_decode($historial['top_actividades'], true) ?: [];
        $top_clientes = json_decode($historial['top_clientes'], true) ?: [];
        $horas_por_cliente = json_decode($historial['horas_por_cliente'], true) ?: [];
        $actividades_por_tipo = json_decode($historial['actividades_por_tipo'], true) ?: [];
        $horas_extras = $historial['horas_extras'] ?? 0;
        $horas_normales = $historial['horas_normales'] ?? 0;
        
        // Datos de metas (si existen)
        $meta_mensual = $historial_metas['meta_mensual'] ?? 0;
        $horas_alcanzadas = $historial_metas['horas_alcanzadas'] ?? 0;
        $meta_alcanzada = $historial_metas['meta_alcanzada'] ?? false;
        $dias_habiles_mes = $historial_metas['dias_habiles_mes'] ?? 0;
        $dias_con_registro = $historial_metas['dias_con_registro'] ?? 0;
        $porcentaje_cobertura = $historial_metas['porcentaje_cobertura'] ?? 0;
        $horas_faltantes = $historial_metas['horas_faltantes'] ?? 0;
        $horas_extra_sobre_meta = $historial_metas['horas_extra'] ?? 0;
        
        // Log de información de metas
        if ($historial_metas) {
            echo "📊 Metas encontradas para {$usuario['name']}: Meta " . number_format($meta_mensual, 1) . "h, Alcanzadas " . number_format($horas_alcanzadas, 1) . "h (" . ($meta_alcanzada ? "✅ ALCANZADA" : "⚠️ NO ALCANZADA") . ")\n";
        } else {
            echo "ℹ️ No hay datos de metas para {$usuario['name']} en $mes\n";
        }
        
        // Enviar email
        $resultado = $emailService->enviarEmailCorporativo(
            $usuario['email'],
            $usuario['name'],
            "Reporte de actividad mensual - " . date('F Y', strtotime($mes . '-01')) . " - " . $usuario['name'],
            'reportes/actividad-mensual',
            [
                'nombre' => $usuario['name'],
                'mes' => date('F Y', strtotime($mes . '-01')),
                'top_actividades' => $top_actividades,
                'top_clientes' => $top_clientes,
                'horas_por_cliente' => $horas_por_cliente,
                'actividades_por_tipo' => $actividades_por_tipo,
                'horas_extras' => $horas_extras,
                'horas_normales' => $horas_normales,
                'meta_mensual' => $meta_mensual,
                'horas_alcanzadas' => $horas_alcanzadas,
                'meta_alcanzada' => $meta_alcanzada,
                'dias_habiles_mes' => $dias_habiles_mes,
                'dias_con_registro' => $dias_con_registro,
                'porcentaje_cobertura' => $porcentaje_cobertura,
                'horas_faltantes' => $horas_faltantes,
                'horas_extra_sobre_meta' => $horas_extra_sobre_meta,
            ]
        );
        
        if ($resultado) {
            echo "✅ Email enviado a {$usuario['name']} ({$usuario['email']})\n";
            $enviados++;
        } else {
            echo "❌ Error enviando email a {$usuario['name']}\n";
            $errores++;
        }
        
    } catch (Exception $e) {
        echo "❌ Error procesando {$usuario['name']}: " . $e->getMessage() . "\n";
        $errores++;
    }
}

echo "\n📈 Resumen:\n";
echo "✅ Emails enviados: $enviados\n";
echo "❌ Errores: $errores\n";
echo "📅 Mes procesado: $mes\n";
echo "🎯 Reportes incluyen información de metas alcanzadas\n";
echo "📊 Datos de metas obtenidos de historial_metas_alcanzadas\n";

/**
 * Generar contenido HTML del reporte
 */
function generarReporteHTML($nombre_usuario, $mes, $top_actividades, $top_clientes, $horas_por_cliente, $actividades_por_tipo, $horas_extras, $horas_normales, $meta_mensual, $horas_alcanzadas, $meta_alcanzada, $dias_habiles_mes, $dias_con_registro, $porcentaje_cobertura, $horas_faltantes, $horas_extra_sobre_meta) {
    $mes_nombre = date('F Y', strtotime($mes . '-01'));
    
    $html = '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reporte de Actividad Mensual</title>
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
            .user-banner {
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                padding: 25px;
                border-bottom: 3px solid #002884;
            }
            .user-banner h2 {
                margin: 0;
                color: #002884;
                font-size: 1.8em;
            }
            .user-banner p {
                margin: 10px 0 0 0;
                color: #666;
                font-size: 1.1em;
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
            .report-table {
                width: 100%;
                border-collapse: collapse;
                margin: 15px 0;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
            .report-table th {
                background: #002884;
                color: white;
                padding: 15px 12px;
                text-align: left;
                font-weight: 600;
            }
            .report-table td {
                padding: 15px 12px;
                border-bottom: 1px solid #f0f0f0;
            }
            .report-table tr:nth-child(even) {
                background-color: #f8f9fa;
            }
            .report-table tr:hover {
                background-color: #e9ecef;
            }
            .table-purple th { background: #9a3597; }
            .table-orange th { background: #eb9326; }
            .table-cyan th { background: #00afd3; }
            .table-teal th { background: #00aeab; }
            .next-steps {
                background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
                padding: 25px;
                border-radius: 10px;
                border-left: 5px solid #00afd3;
            }
            .next-steps h4 {
                color: #002884;
                margin-top: 0;
            }
            .next-steps ul {
                margin: 15px 0;
                padding-left: 20px;
            }
            .next-steps li {
                margin-bottom: 8px;
                color: #424242;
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
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1><span class="emoji">📊</span>Reporte de Actividad Mensual</h1>
                <p>Russell Bedford Paraguay - ' . $mes_nombre . '</p>
            </div>
            
            <div class="user-banner">
                <h2><span class="emoji">👤</span>' . htmlspecialchars($nombre_usuario) . '</h2>
                <p>Este es tu reporte de actividad para el mes de <strong>' . $mes_nombre . '</strong>.</p>
            </div>
            
            <div class="content">
                <div class="section">
                    <h3><span class="emoji">⭐</span>Top 5 Actividades Más Realizadas</h3>
                    <table class="report-table table-purple">
                        <thead>
                            <tr>
                                <th>Actividad</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>';
    
    if (!empty($top_actividades)) {
        foreach ($top_actividades as $actividad) {
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($actividad['actividad']) . '</td>';
            $html .= '<td style="text-align: center; font-weight: 600;">' . $actividad['cantidad'] . '</td>';
            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="2" style="text-align: center; padding: 15px; color: #666;">No hay datos disponibles</td></tr>';
    }
    
    $html .= '
                        </tbody>
                    </table>
                </div>
                
                <div class="section">
                    <h3><span class="emoji">👥</span>Top 5 Clientes Más Atendidos</h3>
                    <table class="report-table table-orange">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Interacciones</th>
                            </tr>
                        </thead>
                        <tbody>';
    
    if (!empty($top_clientes)) {
        foreach ($top_clientes as $cliente) {
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($cliente['cliente']) . '</td>';
            $html .= '<td style="text-align: center; font-weight: 600;">' . $cliente['cantidad'] . '</td>';
            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="2" style="text-align: center; padding: 15px; color: #666;">No hay datos disponibles</td></tr>';
    }
    
    $html .= '
                        </tbody>
                    </table>
                </div>
                
                <div class="section">
                    <h3><span class="emoji">⏰</span>Horas Dedicadas por Cliente</h3>
                    <table class="report-table table-cyan">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Horas</th>
                            </tr>
                        </thead>
                        <tbody>';
    
    if (!empty($horas_por_cliente)) {
        foreach ($horas_por_cliente as $cliente) {
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($cliente['cliente']) . '</td>';
            $html .= '<td style="text-align: center; font-weight: 600;">' . number_format($cliente['horas'], 1) . 'h</td>';
            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="2" style="text-align: center; padding: 15px; color: #666;">No hay datos disponibles</td></tr>';
    }
    
    $html .= '
                        </tbody>
                    </table>
                </div>
                
                <div class="section">
                    <h3><span class="emoji">📈</span>Distribución de Actividades por Tipo</h3>
                    <table class="report-table table-teal">
                        <thead>
                            <tr>
                                <th>Tipo de Actividad</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>';
    
    if (!empty($actividades_por_tipo)) {
        foreach ($actividades_por_tipo as $actividad) {
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($actividad['actividad']) . '</td>';
            $html .= '<td style="text-align: center; font-weight: 600;">' . $actividad['cantidad'] . '</td>';
            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="2" style="text-align: center; padding: 15px; color: #666;">No hay datos disponibles</td></tr>';
    }
    
    $html .= '
                        </tbody>
                    </table>
                </div>
                
                <div class="section">
                    <h3><span class="emoji">⏰</span>Horas Trabajadas</h3>
                    <table class="report-table table-teal">
                        <thead>
                            <tr>
                                <th>Concepto</th>
                                <th>Horas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Horas Normales (hasta 17:31)</strong></td>
                                <td style="text-align: center; font-weight: 600; color: #27ae60;">' . number_format($horas_normales, 1) . 'h</td>
                            </tr>
                            <tr>
                                <td><strong>Horas Extra (después de 17:31)</strong></td>
                                <td style="text-align: center; font-weight: 600; color: #e74c3c;">' . number_format($horas_extras, 1) . 'h</td>
                            </tr>
                            <tr style="background-color: #f8f9fa; font-weight: bold;">
                                <td><strong>TOTAL HORAS</strong></td>
                                <td style="text-align: center; font-weight: 700; color: #2c3e50;">' . number_format($horas_normales + $horas_extras, 1) . 'h</td>
                            </tr>
                        </tbody>
                    </table>
                    <p style="margin-top: 10px; font-size: 0.9em; color: #666; font-style: italic;">
                        <span class="emoji">ℹ️</span>Las horas se calculan automáticamente: normales hasta las 17:31 y extras después de las 17:31.
                    </p>
                </div>
                
                <div class="section">
                    <h3><span class="emoji">🎯</span>Meta Mensual de Horas</h3>
                    <table class="report-table table-orange">
                        <thead>
                            <tr>
                                <th>Concepto</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Meta Mensual</strong></td>
                                <td style="text-align: center; font-weight: 600; color: #2c3e50;">' . number_format($meta_mensual, 1) . 'h</td>
                            </tr>
                            <tr>
                                <td><strong>Horas Alcanzadas</strong></td>
                                <td style="text-align: center; font-weight: 600; color: #27ae60;">' . number_format($horas_alcanzadas, 1) . 'h</td>
                            </tr>
                            <tr>
                                <td><strong>Días Laborales del Mes</strong></td>
                                <td style="text-align: center; font-weight: 600; color: #3498db;">' . $dias_habiles_mes . ' días</td>
                            </tr>
                            <tr>
                                <td><strong>Días con Registro</strong></td>
                                <td style="text-align: center; font-weight: 600; color: #9b59b6;">' . $dias_con_registro . ' días</td>
                            </tr>
                            <tr>
                                <td><strong>Porcentaje de Cobertura</strong></td>
                                <td style="text-align: center; font-weight: 600; color: #e67e22;">' . $porcentaje_cobertura . '%</td>
                            </tr>';
    
    if ($meta_alcanzada) {
        $html .= '
                            <tr style="background-color: #d4edda; font-weight: bold;">
                                <td><strong>🎉 ¡META ALCANZADA!</strong></td>
                                <td style="text-align: center; font-weight: 700; color: #155724;">+' . number_format($horas_extra_sobre_meta, 1) . 'h extra</td>
                            </tr>';
    } else {
        $html .= '
                            <tr style="background-color: #f8d7da; font-weight: bold;">
                                <td><strong>⚠️ Meta No Alcanzada</strong></td>
                                <td style="text-align: center; font-weight: 700; color: #721c24;">Faltan ' . number_format($horas_faltantes, 1) . 'h</td>
                            </tr>';
    }
    
    $html .= '
                        </tbody>
                    </table>
                    <p style="margin-top: 10px; font-size: 0.9em; color: #666; font-style: italic;">
                        <span class="emoji">ℹ️</span>La meta se calcula basada en ' . $dias_habiles_mes . ' días laborales × 8 horas por día.
                    </p>
                </div>
                
                <div class="next-steps">
                    <h4><span class="emoji">💡</span>Próximos Pasos</h4>
                    <ul>
                        <li>Revisa tus métricas de rendimiento</li>
                        <li>Identifica oportunidades de mejora</li>
                        <li>Planifica las actividades del próximo mes</li>
                        <li>Mantén el contacto con tus clientes principales</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer">
                <p><strong>Russell Bedford Paraguay</strong></p>
                <p>Este reporte fue generado automáticamente por el sistema APP</p>
                <p>Fecha de generación: ' . date('d/m/Y H:i:s') . '</p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

/**
 * Generar contenido de texto del reporte
 */
function generarReporteTexto($nombre_usuario, $mes, $top_actividades, $top_clientes, $horas_por_cliente, $actividades_por_tipo, $horas_extras, $horas_normales, $meta_mensual, $horas_alcanzadas, $meta_alcanzada, $dias_habiles_mes, $dias_con_registro, $porcentaje_cobertura, $horas_faltantes, $horas_extra_sobre_meta) {
    $mes_nombre = date('F Y', strtotime($mes . '-01'));
    
    $texto = "REPORTE DE ACTIVIDAD MENSUAL\n";
    $texto .= "Russell Bedford Paraguay - $mes_nombre\n\n";
    $texto .= "USUARIO: $nombre_usuario\n";
    $texto .= "Este es tu reporte de actividad para el mes de $mes_nombre.\n\n";
    
    $texto .= "TOP 5 ACTIVIDADES MÁS REALIZADAS:\n";
    if (!empty($top_actividades)) {
        foreach ($top_actividades as $actividad) {
            $texto .= "- {$actividad['actividad']}: {$actividad['cantidad']}\n";
        }
    } else {
        $texto .= "- No hay datos disponibles\n";
    }
    $texto .= "\n";
    
    $texto .= "TOP 5 CLIENTES MÁS ATENDIDOS:\n";
    if (!empty($top_clientes)) {
        foreach ($top_clientes as $cliente) {
            $texto .= "- {$cliente['cliente']}: {$cliente['cantidad']}\n";
        }
    } else {
        $texto .= "- No hay datos disponibles\n";
    }
    $texto .= "\n";
    
    $texto .= "HORAS DEDICADAS POR CLIENTE:\n";
    if (!empty($horas_por_cliente)) {
        foreach ($horas_por_cliente as $cliente) {
            $texto .= "- {$cliente['cliente']}: " . number_format($cliente['horas'], 1) . " horas\n";
        }
    } else {
        $texto .= "- No hay datos disponibles\n";
    }
    $texto .= "\n";
    
    $texto .= "HORAS TRABAJADAS:\n";
    $texto .= "- Horas Normales (hasta 17:31): " . number_format($horas_normales, 1) . " horas\n";
    $texto .= "- Horas Extra (después de 17:31): " . number_format($horas_extras, 1) . " horas\n";
    $texto .= "- TOTAL HORAS: " . number_format($horas_normales + $horas_extras, 1) . " horas\n";
    $texto .= "\n";
    
    $texto .= "META MENSUAL DE HORAS:\n";
    $texto .= "- Meta Mensual: " . number_format($meta_mensual, 1) . " horas\n";
    $texto .= "- Horas Alcanzadas: " . number_format($horas_alcanzadas, 1) . " horas\n";
    $texto .= "- Días Laborales del Mes: " . $dias_habiles_mes . " días\n";
    $texto .= "- Días con Registro: " . $dias_con_registro . " días\n";
    $texto .= "- Porcentaje de Cobertura: " . $porcentaje_cobertura . "%\n";
    
    if ($meta_alcanzada) {
        $texto .= "- 🎉 ¡META ALCANZADA! +" . number_format($horas_extra_sobre_meta, 1) . " horas extra\n";
    } else {
        $texto .= "- ⚠️ Meta No Alcanzada - Faltan " . number_format($horas_faltantes, 1) . " horas\n";
    }
    $texto .= "\n";
    
    $texto .= "DISTRIBUCIÓN DE ACTIVIDADES POR TIPO:\n";
    if (!empty($actividades_por_tipo)) {
        foreach ($actividades_por_tipo as $actividad) {
            $texto .= "- {$actividad['actividad']}: {$actividad['cantidad']}\n";
        }
    } else {
        $texto .= "- No hay datos disponibles\n";
    }
    $texto .= "\n";
    
    $texto .= "PRÓXIMOS PASOS:\n";
    $texto .= "- Revisa tus métricas de rendimiento\n";
    $texto .= "- Identifica oportunidades de mejora\n";
    $texto .= "- Planifica las actividades del próximo mes\n";
    $texto .= "- Mantén el contacto con tus clientes principales\n\n";
    
    $texto .= "---\n";
    $texto .= "Russell Bedford Paraguay\n";
    $texto .= "Este reporte fue generado automáticamente por el sistema APP\n";
    $texto .= "Fecha de generación: " . date('d/m/Y H:i:s') . "\n";
    
    return $texto;
}
?> 
