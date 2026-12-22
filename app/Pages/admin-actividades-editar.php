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
$mensaje_exito = '';
$actividad = null;

// Obtener ID de la actividad a editar
$actividad_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$actividad_id) {
    header('Location: '.ActividadRoutes::crm());
    exit;
}

// Obtener datos de la actividad
try {
    $stmt = $pdo->prepare("
        SELECT * FROM crm_actividades 
        WHERE id = ?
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

// Procesar formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $user_id = $_POST['user_id'] ?: null;
    $tipo_actividad_id = $_POST['tipo_actividad_id'];
    $fecha_hora = $_POST['fecha_hora'];
    $duracion = $_POST['duracion'] ?: null;
    $notas = $_POST['notas'] ?: null;
    $resultado = $_POST['resultado'] ?: null;
    $proximo_paso = $_POST['proximo_paso'] ?: null;
    $recordatorio_fecha = $_POST['recordatorio_fecha'] ?: null;

    // Validación
    if (empty($cliente_id) || empty($tipo_actividad_id) || empty($fecha_hora)) {
        $mensaje_error = 'Error: Debes seleccionar cliente, tipo de actividad y fecha/hora.';
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE crm_actividades 
                SET cliente_id = ?, user_id = ?, tipo_actividad_id = ?, fecha_hora = ?, 
                    duracion = ?, notas = ?, resultado = ?, proximo_paso = ?, recordatorio_fecha = ?
                WHERE id = ?
            ");
            $stmt->execute([$cliente_id, $user_id, $tipo_actividad_id, $fecha_hora, 
                          $duracion, $notas, $resultado, $proximo_paso, $recordatorio_fecha, $actividad_id]);
            
            $mensaje_exito = 'Actividad CRM actualizada exitosamente.';
            
            // Recargar datos de la actividad
            $stmt = $pdo->prepare("SELECT * FROM crm_actividades WHERE id = ?");
            $stmt->execute([$actividad_id]);
            $actividad = $stmt->fetch();
        } catch (PDOException $e) {
            $mensaje_error = 'Error al actualizar la actividad: ' . $e->getMessage();
        }
    }
}

// Datos para los selects
$clientes = $pdo->query("SELECT id, nombre FROM clientes ORDER BY nombre ASC")->fetchAll();
$usuarios = $pdo->query("SELECT id, name FROM users ORDER BY name ASC")->fetchAll();
$tipos_actividad = $pdo->query("SELECT id, nombre FROM crm_tipos_actividad ORDER BY nombre ASC")->fetchAll();
require dirname(__DIR__, 2).'/views/actividades/crm-editar.php';
