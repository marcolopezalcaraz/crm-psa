<?php
// Incluir dependencias RBAC
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/actividades_module.php';

// Inicializar middleware de autenticación
$auth = new AuthMiddleware();

// Verificar permisos para ver registros
$auth->requirePermission('registros.view');

// Obtener información del usuario
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();

// Obtener filtros
$fecha_desde = $_GET['fecha_desde'] ?? date('Y-m-01'); // Primer día del mes actual
$fecha_hasta = $_GET['fecha_hasta'] ?? date('Y-m-d'); // Hoy
$usuario_id = $_GET['usuario_id'] ?? '';
$cliente_id = $_GET['cliente_id'] ?? '';
$departamento_id = $_GET['departamento_id'] ?? '';

$registro_repo=actividades_registro_repository($pdo);$filtros=['fecha_desde'=>$fecha_desde,'fecha_hasta'=>$fecha_hasta,'usuario_id'=>$usuario_id,'cliente_id'=>$cliente_id,'departamento_id'=>$departamento_id];$registros=$registro_repo->listar($filtros);$solapamientos=$registro_repo->solapamientos($filtros);$catalogos=$registro_repo->catalogosFiltros();$usuarios=$catalogos['usuarios'];$clientes=$catalogos['clientes'];$departamentos=$catalogos['departamentos'];
require dirname(__DIR__, 2).'/views/dashboards/admin_registros.php';
