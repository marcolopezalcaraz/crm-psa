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
$modal = (string) ($_GET['modal'] ?? $_POST['modal'] ?? '') === '1';
$contrato_id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$repo = contratos_economia_repository($pdo);
$service = contratos_economia_service($pdo);
$schema_disponible = $repo->schemaDisponible();
$contrato = $schema_disponible && $contrato_id > 0 ? $repo->contrato($contrato_id) : null;
if ($schema_disponible && !$contrato) {
    header('Location: ' . ContratoRoutes::dashboard(['error' => 'contrato_no_encontrado']));
    exit;
}

$mensaje = trim((string) ($_GET['mensaje'] ?? ''));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $schema_disponible) {
    try {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            throw new InvalidArgumentException('La sesión del formulario expiró. Recargue la página.');
        }
        $service->guardarContrato($contrato_id, $_POST, (int) $user_id);
        $redirectQuery = ['mensaje' => 'configuracion_guardada'];
        if ($modal) {
            $redirectQuery['modal'] = 1;
        }
        header('Location: ' . ContratoEconomicoRoutes::contrato($contrato_id, $redirectQuery));
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (PDOException $e) {
        error_log('Contrato económico: ' . $e->getMessage());
        $error = 'No se pudo guardar la configuración económica del contrato.';
    }
}

$cargos = $schema_disponible ? $repo->cargos(true) : [];
$presupuesto = $schema_disponible ? $repo->presupuestoContrato($contrato_id) : [];
$presupuesto_por_cargo = [];
foreach ($presupuesto as $fila) {
    $presupuesto_por_cargo[(int) $fila['cargo_id']] = $fila;
}
$equipo_ids = $contrato ? $service->idsEquipoContrato($contrato) : [];
$equipo = $schema_disponible ? $repo->equipoContrato($equipo_ids) : [];
$cargos_equipo = $schema_disponible ? $repo->cargosEquipoContrato($contrato_id) : [];
$cargo_por_usuario = [];
$cargo_guardado_por_usuario = [];
foreach ($cargos_equipo as $fila) {
    $usuario_id_equipo = (int) $fila['usuario_id'];
    $cargo_guardado_por_usuario[$usuario_id_equipo] = true;
    $cargo_por_usuario[$usuario_id_equipo] = (int) $fila['cargo_id'];
}
$cargos_validos = array_fill_keys(array_map(static fn(array $cargo): int => (int) $cargo['id'], $cargos), true);
$cargo_sugerido_por_usuario = [];
foreach ($equipo as $miembro) {
    $usuario_id_equipo = (int) $miembro['id'];
    $cargo_profesional_id = (int) ($miembro['cargo_profesional_id'] ?? 0);
    if (!isset($cargo_guardado_por_usuario[$usuario_id_equipo])
        && $cargo_profesional_id > 0
        && isset($cargos_validos[$cargo_profesional_id])) {
        $cargo_por_usuario[$usuario_id_equipo] = $cargo_profesional_id;
        $cargo_sugerido_por_usuario[$usuario_id_equipo] = true;
    }
}
$resumen = $schema_disponible ? $service->resumenContrato($contrato_id) : null;
$csrf_token = generateCSRFToken();
$page_title = 'Control económico del contrato';
require dirname(__DIR__, 2) . '/views/contratos/control-economico-contrato.php';
