<?php

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 2) . '/includes/cotizador_module.php';

$auth = new AuthMiddleware();
if (!$auth->isAdmin()) {
    header('Location: ' . AuthRoutes::accesoDenegado());
    exit;
}

$user_id = (int) $auth->getUserId();
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$repo = cotizador_repository($pdo);
$service = cotizador_service($pdo);
$schema_disponible = $repo->schemaDisponible();
$responsables = $repo->administradoresActivos();
$error = '';
$mensaje = trim((string) ($_GET['mensaje'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $schema_disponible) {
    try {
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            throw new InvalidArgumentException('La sesión del formulario expiró. Recargue la página.');
        }
        $id = $service->guardar($_POST, $user_id);
        header('Location: ' . CotizadorRoutes::dashboard(['mensaje' => 'guardada', 'id' => $id]));
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        error_log('Cotizador: ' . $e->getMessage());
        $error = 'No se pudo guardar la cotización.';
    }
}

$catalogo = CotizadorCatalog::paraJavascript();
$recientes = $schema_disponible ? $repo->recientes() : [];
$csrf_token = generateCSRFToken();
$page_title = 'Cotizador de servicios';
require dirname(__DIR__, 2) . '/views/cotizador/index.php';
