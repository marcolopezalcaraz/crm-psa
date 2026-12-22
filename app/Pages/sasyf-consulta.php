<?php

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 2) . '/includes/sasyf_module.php';

$auth = new AuthMiddleware();
if (!$auth->isAdmin()
    || !defined('SASYF_ENABLED')
    || !SASYF_ENABLED
    || (defined('SASYF_ON_REQUEST_MODE') && SASYF_ON_REQUEST_MODE)
) {
    header('Location: ' . AuthRoutes::accesoDenegado());
    exit;
}

$user_id = (int) $auth->getUserId();
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$termino = trim((string) ($_GET['q'] ?? ''));
$persona_id = filter_var($_GET['persona'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$pedido_id = filter_var($_GET['pedido'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$resumen = [];
$clientes = [];
$cliente = null;
$contratos = [];
$contrato = null;
$cuotas = [];
$ventas = [];
$cuotas_cliente = [];
$ventas_cliente = [];
$panel_cliente = [];
$error = '';

try {
    $repo = sasyf_read_repository();
    $resumen = $repo->resumen();
    if ($termino !== '') {
        $clientes = $repo->buscarClientes($termino);
    }
    if ($persona_id > 0) {
        $cliente = $repo->cliente($persona_id);
        if ($cliente === null) {
            throw new InvalidArgumentException('El cliente indicado no existe en el catálogo de SASYF.');
        }
        $contratos = $repo->contratosCliente($persona_id);
        $cuotas_cliente = $repo->cuotasCliente($persona_id);
        $ventas_cliente = $repo->ventasCliente($persona_id);
        $panel_cliente = SasyfClientDashboard::build($contratos, $cuotas_cliente, $ventas_cliente);
    }
    if ($persona_id > 0 && $pedido_id > 0) {
        $contrato = $repo->contrato($persona_id, $pedido_id);
        if ($contrato === null) {
            throw new InvalidArgumentException('El contrato no corresponde al cliente seleccionado.');
        }
        $cuotas = $repo->cuotasContrato($pedido_id);
        $ventas = $repo->ventasContrato($pedido_id);
    }
} catch (InvalidArgumentException $e) {
    $error = $e->getMessage();
} catch (Throwable $e) {
    app_log('error', 'No se pudo consultar SASYF', [
        'exception_type' => get_class($e),
        'exception_code' => (string) $e->getCode(),
    ]);
    $error = 'No se pudo conectar con SASYF. Verifique el DSN y la disponibilidad del servidor.';
}

$page_title = 'Integración SASYF' . (SASYF_EVALUATION_MODE ? ' — En evaluación' : '');
$include_charts = $cliente !== null;
require dirname(__DIR__, 2) . '/views/sasyf/index.php';
