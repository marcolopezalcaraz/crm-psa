<?php

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 2) . '/includes/contratos_module.php';

$auth = new AuthMiddleware();
if (!$auth->isAdmin()) {
    header('Location: ' . AuthRoutes::accesoDenegado());
    exit;
}

$user_id = $auth->getUserId();
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$repo = contratos_economia_repository($pdo);
$service = contratos_economia_service($pdo);
$schema_disponible = $repo->schemaDisponible();
$mensaje = trim((string) ($_GET['mensaje'] ?? ''));
$error = trim((string) ($_GET['error'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $schema_disponible) {
    try {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            throw new InvalidArgumentException('La sesión del formulario expiró. Recargue la página.');
        }
        $accion = (string) ($_POST['accion'] ?? '');
        if ($accion === 'cargo') {
            $service->guardarCargo($_POST);
            $mensaje = 'cargo_guardado';
        } elseif ($accion === 'tarifa') {
            $service->guardarTarifaCargo($_POST, (int) $user_id);
            $mensaje = 'tarifa_guardada';
        } elseif ($accion === 'costo') {
            $service->guardarCostoUsuario($_POST, (int) $user_id);
            $mensaje = 'costo_guardado';
        } else {
            throw new InvalidArgumentException('Acción no reconocida.');
        }
        header('Location: ' . ContratoEconomicoRoutes::administracion(['mensaje' => $mensaje]));
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (PDOException $e) {
        error_log('Control económico: ' . $e->getMessage());
        $error = 'No se pudo guardar. Verifique que no exista otro registro con los mismos datos.';
    }
}

$cargos = $schema_disponible ? $repo->cargos() : [];
$usuarios = $schema_disponible ? $repo->usuarios() : [];
$tarifas_historicas = $schema_disponible ? $repo->tarifasHistoricas() : [];
$costos_historicos = $schema_disponible ? $repo->costosHistoricos() : [];
$csrf_token = generateCSRFToken();
$page_title = 'Control económico de contratos';
require dirname(__DIR__, 2) . '/views/contratos/control-economico-admin.php';
