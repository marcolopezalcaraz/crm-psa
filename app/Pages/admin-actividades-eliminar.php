<?php
require 'includes/db.php';
require 'includes/AuthMiddleware.php';
require_once 'includes/rbac_config.php';
require_once 'includes/actividades_module.php';
require_once 'app/Auth/AuthRoutes.php';

// Inicializar el sistema RBAC
$auth = new AuthMiddleware($pdo);
if (!$auth->hasPermission('actividades.admin')) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

$mensaje_error = '';
$actividad = null;

// Obtener ID de la actividad a eliminar
$actividad_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$actividad_id) {
    header('Location: '.ActividadRoutes::crm());
    exit;
}

// Obtener datos de la actividad para mostrar confirmación
try {
    $stmt = $pdo->prepare("
        SELECT 
            ca.*,
            c.nombre AS cliente_nombre,
            u.name AS usuario_nombre,
            ta.nombre AS tipo_actividad_nombre
        FROM crm_actividades ca
        LEFT JOIN clientes c ON ca.cliente_id = c.id
        LEFT JOIN users u ON ca.user_id = u.id
        LEFT JOIN crm_tipos_actividad ta ON ca.tipo_actividad_id = ta.id
        WHERE ca.id = ?
    ");
    $stmt->execute([$actividad_id]);
    $actividad = $stmt->fetch();
    
    if (!$actividad) {
        header('Location: '.ActividadRoutes::crm());
        exit;
    }
} catch (PDOException $e) {
    $mensaje_error = 'Error al cargar la actividad: ' . $e->getMessage();
}

// Procesar eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_eliminacion'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM crm_actividades WHERE id = ?");
        $stmt->execute([$actividad_id]);
        
        header('Location: '.ActividadRoutes::crm(['mensaje'=>'actividad_eliminada']));
        exit;
    } catch (PDOException $e) {
        $mensaje_error = 'Error al eliminar la actividad: ' . $e->getMessage();
    }
}
require dirname(__DIR__, 2).'/views/actividades/crm-eliminar.php';
