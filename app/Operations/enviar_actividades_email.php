<?php
/**
 * Enviar actividades filtradas por correo
 * Usa los filtros fecha_desde y fecha_hasta para enviar las actividades al email del usuario
 */
require_once 'includes/db.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/email_service.php';
require_once 'includes/registros_validacion_helper.php';
require_once 'app/Actividades/ActividadRoutes.php';

$auth = new AuthMiddleware();
$auth->requirePermission('perfil.view');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: '.ActividadRoutes::perfil());
    exit;
}

$user_id = $auth->getUserId();
$fecha_desde = $_POST['fecha_desde'] ?? date('Y-m-01');
$fecha_hasta = $_POST['fecha_hasta'] ?? date('Y-m-d');
$email_destino = trim($_POST['email_destino'] ?? '');
$email_cc_raw = trim($_POST['email_cc'] ?? '');
// Parsear CC: separar por coma o punto y coma, filtrar vacíos y validar
$cc_emails = [];
if (!empty($email_cc_raw)) {
    $parts = preg_split('/[,;]+/', $email_cc_raw);
    foreach ($parts as $p) {
        $p = trim($p);
        if (!empty($p) && filter_var($p, FILTER_VALIDATE_EMAIL)) {
            $cc_emails[] = $p;
        }
    }
}

// Obtener usuario
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    header('Location: '.ActividadRoutes::perfil(['error'=>'Usuario no encontrado']));
    exit;
}

$destino_email = !empty($email_destino) ? $email_destino : ($user['email'] ?? '');
$destino_nombre = $user['name'];

if (empty($destino_email)) {
    header('Location: '.ActividadRoutes::perfil(['fecha_desde'=>$fecha_desde,'fecha_hasta'=>$fecha_hasta,'error'=>'No se encontró email para enviar. Contacta al administrador.']));
    exit;
}

// Obtener registros filtrados
$sql = "
    SELECT 
        r.fecha_actividad,
        r.hora_inicio,
        r.hora_fin,
        r.comentario_adicional,
        r.enlace,
        r.mes,
        r.ejercicio_anio,
        c.nombre AS cliente_nombre,
        d.nombre AS departamento_nombre,
        a.descripcion AS actividad_nombre
    FROM registros r
    LEFT JOIN clientes c ON r.cliente_id = c.id
    LEFT JOIN departamentos d ON r.departamento_id = d.id
    LEFT JOIN actividades a ON r.actividad_id = a.id
    WHERE r.user_id = ?
    AND r.fecha_actividad BETWEEN ? AND ?
    ORDER BY r.fecha_actividad DESC, r.hora_inicio DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $fecha_desde, $fecha_hasta]);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Formatear horas decimales como "Xh Ym"
function formatearHorasYMinutosEmail($horas_decimal) {
    if ($horas_decimal == 0) return '0h 0m';
    $total_min = (int) round($horas_decimal * 60);
    $h = floor($total_min / 60);
    $m = $total_min % 60;
    return $h . 'h ' . $m . 'm';
}

// Función para calcular horas normales y extras (misma lógica que profile-dashboard)


// Generar HTML del email
$fecha_desde_fmt = date('d/m/Y', strtotime($fecha_desde));
$fecha_hasta_fmt = date('d/m/Y', strtotime($fecha_hasta));

$asunto = 'Mis Actividades - ' . htmlspecialchars($user['name']) . ' - ' . $fecha_desde_fmt . ' - ' . $fecha_hasta_fmt . ' | Russell Bedford';

try {
    $emailService = new EmailService();
    $registrosPlantilla = [];
    $totalNormales = 0.0;
    $totalExtras = 0.0;
    foreach ($registros as $registro) {
        $calculo = calcularHorasNormalesYExtrasRegistro(
            $registro['hora_inicio'] ?? '00:00:00',
            $registro['hora_fin'] ?? '00:00:00',
            $registro['fecha_actividad']
        );
        $totalNormales += (float) $calculo['horas_normales'];
        $totalExtras += (float) $calculo['horas_extras'];
        $registrosPlantilla[] = [
            'fecha' => date('d/m/Y', strtotime((string) $registro['fecha_actividad'])),
            'cliente' => (string) ($registro['cliente_nombre'] ?? 'Sin cliente'),
            'actividad' => (string) ($registro['actividad_nombre'] ?? 'Sin actividad'),
            'horario' => substr((string) ($registro['hora_inicio'] ?? ''), 0, 5) . ' - '
                . substr((string) ($registro['hora_fin'] ?? ''), 0, 5),
            'horas_normales' => formatearHorasYMinutosEmail((float) $calculo['horas_normales']),
            'horas_extras' => formatearHorasYMinutosEmail((float) $calculo['horas_extras']),
        ];
    }
    $enviado = $emailService->enviarEmailCorporativo(
        $destino_email,
        $destino_nombre,
        $asunto,
        'actividades/reporte-filtrado',
        [
            'usuario' => (string) $user['name'],
            'fecha_desde' => $fecha_desde_fmt,
            'fecha_hasta' => $fecha_hasta_fmt,
            'registros' => $registrosPlantilla,
            'total_normales' => formatearHorasYMinutosEmail($totalNormales),
            'total_extras' => formatearHorasYMinutosEmail($totalExtras),
        ],
        $cc_emails
    );
    
    if ($enviado) {
        $msg = 'Actividades enviadas correctamente a ' . $destino_email;
        if (!empty($cc_emails)) {
            $msg .= ' (con copia a ' . implode(', ', $cc_emails) . ')';
        }
        $msg .= '.';
        header('Location: '.ActividadRoutes::perfil(['fecha_desde'=>$fecha_desde,'fecha_hasta'=>$fecha_hasta,'success'=>1,'message'=>$msg]));
    } else {
        header('Location: '.ActividadRoutes::perfil(['fecha_desde'=>$fecha_desde,'fecha_hasta'=>$fecha_hasta,'error'=>'No se pudo enviar el correo.']));
    }
} catch (Exception $e) {
    header('Location: '.ActividadRoutes::perfil(['fecha_desde'=>$fecha_desde,'fecha_hasta'=>$fecha_hasta,'error'=>'Error: '.$e->getMessage()]));
}
