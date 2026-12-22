<?php
// Incluir dependencias
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';

// Configurar headers para JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Inicializar middleware de autenticación
$auth = new AuthMiddleware();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

// Obtener user_id del parámetro o del usuario logueado
$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : $auth->getUserId();

// Verificar que el usuario tenga permisos para ver estos datos
if ($user_id !== $auth->getUserId() && !$auth->hasPermission('admin.view')) {
    http_response_code(403);
    echo json_encode(['error' => 'Sin permisos para ver estos datos']);
    exit;
}

try {
    // Consulta para obtener actividades del usuario desde la tabla registros
    $stmt = $pdo->prepare("
        SELECT 
            r.id,
            r.fecha_actividad,
            r.hora_inicio,
            r.hora_fin,
            r.comentario_adicional,
            r.ejercicio_anio,
            r.mes,
            r.ubicacion,
            CASE 
                WHEN c.nombre IS NOT NULL AND a.descripcion IS NOT NULL THEN CONCAT(c.nombre, ' - ', a.descripcion)
                WHEN a.descripcion IS NOT NULL THEN a.descripcion
                ELSE 'Actividad sin título'
            END as titulo,
            COALESCE(c.nombre, 'Sin cliente') as cliente,
            COALESCE(a.descripcion, 'Sin actividad') as actividad,
            COALESCE(d.nombre, 'Sin departamento') as departamento,
            COALESCE(a.id, 1) as actividad_id
        FROM registros r
        LEFT JOIN clientes c ON r.cliente_id = c.id
        LEFT JOIN actividades a ON r.actividad_id = a.id
        LEFT JOIN departamentos d ON r.departamento_id = d.id
        WHERE r.user_id = ?
        AND r.fecha_actividad IS NOT NULL
        ORDER BY r.fecha_actividad DESC, r.hora_inicio ASC
    ");
    
    $stmt->execute([$user_id]);
    $actividades = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Debug: Log para verificar datos
    error_log("Actividades encontradas para usuario $user_id: " . count($actividades));
    
    // Formatear datos para FullCalendar
    $eventos = [];
    foreach ($actividades as $actividad) {
        // Crear título del evento
        $titulo = $actividad['titulo'];
        
        // Formatear fechas y horas
        $fecha = $actividad['fecha_actividad'];
        $hora_inicio = $actividad['hora_inicio'];
        $hora_fin = $actividad['hora_fin'];
        
        // Asegurar que las horas estén en formato correcto
        if (empty($hora_inicio)) {
            $hora_inicio = '08:00:00';
        }
        if (empty($hora_fin)) {
            $hora_fin = '09:00:00';
        }
        
        // Convertir a formato ISO para FullCalendar
        $start_datetime = $fecha . 'T' . $hora_inicio;
        $end_datetime = $fecha . 'T' . $hora_fin;
        
        // Crear el evento para FullCalendar
        $evento = [
            'id' => (int)$actividad['id'],
            'title' => $titulo,
            'start' => $start_datetime,
            'end' => $end_datetime,
            'backgroundColor' => getEventColor($actividad['actividad_id']),
            'borderColor' => getEventColor($actividad['actividad_id']),
            'allDay' => false,
            'extendedProps' => [
                'cliente' => $actividad['cliente'],
                'actividad' => $actividad['actividad'],
                'comentario' => $actividad['comentario_adicional'],
                'departamento' => $actividad['departamento'],
                'actividad_id' => (int)$actividad['actividad_id'],
                'ejercicio_anio' => $actividad['ejercicio_anio'],
                'mes' => $actividad['mes'],
                'ubicacion' => $actividad['ubicacion']
            ]
        ];
        
        $eventos[] = $evento;
    }
    
    // Debug: Log para verificar eventos procesados
    error_log("Eventos procesados: " . count($eventos));
    
    // Devolver datos en formato JSON
    echo json_encode($eventos);
    
} catch (PDOException $e) {
    error_log("Error en la base de datos: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error en la base de datos: ' . $e->getMessage()]);
} catch (Exception $e) {
    error_log("Error interno: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error interno: ' . $e->getMessage()]);
}

// Función para obtener color según tipo de actividad
function getEventColor($actividadId) {
    $colors = [
        1 => '#00aed2', // Primaria - Azul
        2 => '#324693', // Éxito - Azul oscuro
        3 => '#945295', // Info - Morado
        4 => '#eb9326', // Warning - Naranja
        5 => '#28a745', // Success - Verde
        6 => '#dc3545'  // Danger - Rojo
    ];
    return $colors[$actividadId] ?? '#6c757d';
}
?> 