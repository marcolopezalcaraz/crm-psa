<?php
/**
 * Sincroniza cliente_servicios desde contratos_servicios (one-time o repetible, idempotente).
 *
 * Solo CLI: php app/Operations/sincronizar_cliente_servicios_desde_contratos.php --run
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if (!in_array('--run', $argv ?? [], true)) {
    fwrite(STDERR, "Uso: php app/Operations/sincronizar_cliente_servicios_desde_contratos.php --run\n");
    exit(1);
}

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/clientes_module.php';
$resultado = clientes_servicios_service($pdo)->sincronizarDesdeContratos();
echo "Clientes con contratos revisados: {$resultado['clientes']}\n";
echo "Pares contrato/servicio distintos: {$resultado['servicios_distintos']}\n";
echo "Vínculos nuevos en cliente_servicios: {$resultado['vinculos_nuevos']}\n";
