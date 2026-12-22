<?php
require_once dirname(__DIR__, 2).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';
require_once 'includes/actividades_module.php';
require_once 'app/Auth/AuthRoutes.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();

$user_id = $auth->getUserId();
$user_role = $auth->getUserRole();
$user_name = $auth->getUserName();

$current_page = 'admin-actividades-dashboard.php';
$required_permissions = getPagePermissions($current_page);

if (!$rbac->hasAnyPermission($required_permissions)) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

// Establecer zona horaria
date_default_timezone_set('America/Asuncion');

$hoy = date('Y-m-d'); // Fecha actual
$actividad_agregada = false;
$mensaje_error = '';
$mensaje_exito = '';
$crm_actividades=actividades_crm_repository($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $actividad_user_id = $_POST['user_id'] ?: null;
    $tipo_actividad_id = $_POST['tipo_actividad_id'];
    $fecha_hora = $_POST['fecha_hora'];
    $duracion = $_POST['duracion'] ?: null;
    $notas = $_POST['notas'] ?: null;
    $resultado = $_POST['resultado'] ?: null;
    $proximo_paso = $_POST['proximo_paso'] ?: null;
    $recordatorio_fecha = $_POST['recordatorio_fecha'] ?: null;

    // Validación simple
    if (empty($cliente_id) || empty($tipo_actividad_id) || empty($fecha_hora)) {
        $mensaje_error = 'Error: Debes seleccionar cliente, tipo de actividad y fecha/hora.';
    } else {
        try {
            $crm_actividades->crear(['cliente_id'=>$cliente_id,'user_id'=>$actividad_user_id,'tipo_actividad_id'=>$tipo_actividad_id,'fecha_hora'=>$fecha_hora,'duracion'=>$duracion,'notas'=>$notas,'resultado'=>$resultado,'proximo_paso'=>$proximo_paso,'recordatorio_fecha'=>$recordatorio_fecha]);
            header('Location: '.ActividadRoutes::crm(['mensaje'=>'actividad_registrada']));
            exit;
        } catch (PDOException $e) {
            $mensaje_error = 'Error al registrar la actividad: ' . $e->getMessage();
        }
    }
}

// Mostrar mensaje de éxito si viene por GET
if (isset($_GET['mensaje'])) {
    if ($_GET['mensaje'] === 'actividad_registrada') {
        $mensaje_exito = 'Actividad CRM registrada exitosamente.';
    } elseif ($_GET['mensaje'] === 'actividad_eliminada') {
        $mensaje_exito = 'Actividad CRM eliminada exitosamente.';
    }
}

// Datos para los selects
$catalogos=$crm_actividades->catalogos();$clientes=$catalogos['clientes'];$usuarios=$catalogos['usuarios'];$tipos_actividad=$catalogos['tipos'];
$actividades_crm=$crm_actividades->listar();$actividades_hoy=$crm_actividades->delUsuarioEnFecha((int)$user_id,$hoy);
require dirname(__DIR__, 2).'/views/dashboards/admin_actividades.php';
