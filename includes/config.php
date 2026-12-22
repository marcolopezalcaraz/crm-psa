<?php
require_once __DIR__ . '/bootstrap.php';

/**
 * Configuración Global del Sistema
 * Russell Bedford Paraguay CRM
 */

// Configuración de la aplicación
define('APP_NAME', 'Russell Bedford Paraguay CRM');
define('APP_VERSION', '1.5.2');
define('APP_ENV', app_env('APP_ENV', 'production'));
define('APP_DEBUG', app_env_bool('APP_DEBUG', false));
define('APP_TIMEZONE', app_env('APP_TIMEZONE', 'America/Asuncion'));
// URL pública del CRM (enlaces en correos y notificaciones)
// Forzar en producción si los correos salen con localhost:
// define('CRM_PUBLIC_URL', 'https://crm.example.invalid');
$crmHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$crmEsLocal = ($crmHost === 'localhost'
    || str_starts_with($crmHost, '127.0.0.1')
    || preg_match('/^localhost:\d+$/', $crmHost));
$crmUrlDetectada = $crmEsLocal ? 'http://localhost/diseno' : 'https://crm.example.invalid';
define('CRM_PUBLIC_URL', rtrim((string) app_env('CRM_PUBLIC_URL', $crmUrlDetectada), '/'));

// Alias de URL general utilizado por servicios internos.
define('APP_URL', CRM_PUBLIC_URL);

// Configuración de la base de datos
define('DB_HOST', app_env('DB_HOST', 'localhost'));
define('DB_PORT', (int) app_env('DB_PORT', '3306'));
define('DB_NAME', app_env('DB_NAME', 'rbpy'));
define('DB_USER', app_env('DB_USER', 'root'));
define('DB_PASS', app_env('DB_PASS', ''));

// Integración SASYF: se habilita por ambiente y puede mostrarse como funcionalidad en evaluación.
define('SASYF_ENABLED', app_env_bool('SASYF_ENABLED', false));
define('SASYF_EVALUATION_MODE', app_env_bool('SASYF_EVALUATION_MODE', true));
define('SASYF_ON_REQUEST_MODE', app_env_bool('SASYF_ON_REQUEST_MODE', false));
define('SASYF_DSN', app_env('SASYF_DSN', 'yml_casco'));
define('SASYF_USER', app_env('SASYF_USER', ''));
define('SASYF_PASS', app_env('SASYF_PASS', ''));

// Configuración de timezone
date_default_timezone_set(APP_TIMEZONE);

// Configuración de moneda
defined('CURRENCY_SYMBOL') || define('CURRENCY_SYMBOL', '₲');
defined('CURRENCY_NAME') || define('CURRENCY_NAME', 'Guaraní');
defined('CURRENCY_FORMAT') || define('CURRENCY_FORMAT', 'es-PY');

// Configuración de paginación
define('ITEMS_PER_PAGE', 25);

// Configuración de archivos
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png']);

// Configuración de notificaciones
define('NOTIFICATION_DAYS_BEFORE_EXPIRY', 7);

// Actividades: solo permitir cargar, editar y eliminar las del día actual
define('ACTIVIDADES_SOLO_FECHA_HOY', true);

// Colores Russell Bedford (para uso en PHP)
$russell_colors = [
    'blue' => '#002884',
    'dark_blue' => '#252951',
    'purple' => '#9a3597',
    'cyan' => '#00afd3',
    'green' => '#00aeab',
    'orange' => '#eb9326'
];

// Estados del sistema
$estados_sistema = [
    'clientes' => ['Activo', 'Inactivo'],
    'prospectos' => ['Nuevo', 'Contactado', 'Calificado', 'Descartado', 'Convertido'],
    'oportunidades' => ['Prospección', 'Calificación', 'Propuesta', 'Negociación', 'Cerrado Ganado', 'Cerrado Perdido'],
    'contratos' => ['Borrador', 'Vigente', 'Finalizado', 'Vencido', 'Cancelado'],
    'seguimientos' => ['Pendiente', 'Completado', 'Cancelado']
];

// Prioridades
$prioridades = ['Baja', 'Media', 'Alta', 'Crítica'];

// Fuentes de contacto
$fuentes_contacto = ['Referido', 'Website', 'Redes Sociales', 'Evento', 'Cold Call', 'Otro'];

// Tipos de seguimiento
$tipos_seguimiento = ['Llamada', 'Email', 'Reunión', 'Propuesta', 'Seguimiento', 'Otro'];

// Días de la semana
$dias_semana = [
    1 => 'Lunes',
    2 => 'Martes', 
    3 => 'Miércoles',
    4 => 'Jueves',
    5 => 'Viernes'
];

// Meses del año
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];

// Configuración de gráficos
$chart_colors = [
    'primary' => '#002884',    // Russell Blue
    'secondary' => '#252951',  // Russell Dark Blue
    'success' => '#00aeab',    // Russell Green
    'info' => '#00afd3',       // Russell Cyan
    'warning' => '#eb9326',    // Russell Orange
    'danger' => '#9a3597'      // Russell Purple
];

// Configuración de permisos por página
$page_permissions = [
    'index-dashboard.php' => ['view_dashboard'],
    'clientes-dashboard.php' => ['view_clientes'],
    'clientes-catalogo.php' => ['view_clientes'],
    'clientes_agregar-dashboard.php' => ['create_clientes'],
    'clientes_editar-dashboard.php' => ['edit_clientes'],
    'clientes-potenciales-dashboard.php' => ['view_prospectos'],
    'oportunidades-dashboard.php' => ['view_oportunidades'],
    'contratos-dashboard.php' => ['view_contratos'],
    'seguimiento-dashboard.php' => ['view_seguimientos'],
    'actividades-dashboard.php' => ['view_actividades'],
    'usuarios-catalogo.php' => ['manage_users'],
    'admin-dashboard.php' => ['admin_access']
];



// Función para formatear moneda
function formatCurrency($amount, $decimals = 0) {
    return CURRENCY_SYMBOL . number_format($amount, $decimals, ',', '.');
}

// Función para formatear fecha
function formatDate($date, $format = 'd/m/Y') {
    if (!$date) return '';
    return date($format, strtotime($date));
}

// Función para formatear fecha y hora
function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    if (!$datetime) return '';
    return date($format, strtotime($datetime));
}

// Función para obtener el nombre del día
function getDayName($day_number) {
    global $dias_semana;
    return isset($dias_semana[$day_number]) ? $dias_semana[$day_number] : '';
}

// Función para obtener el nombre del mes
function getMonthName($month_number) {
    global $meses;
    return isset($meses[$month_number]) ? $meses[$month_number] : '';
}

// Función para validar email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Función para limpiar texto
function cleanText($text) {
    return htmlspecialchars(trim($text), ENT_QUOTES, 'UTF-8');
}

// Función para generar token CSRF
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Función para validar token CSRF
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
