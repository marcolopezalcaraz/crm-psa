<?php

$root = dirname(__DIR__, 2);
require_once $root . '/includes/db.php';
require_once $root . '/includes/contratos_codigo_helper.php';

$ejercicio = (int) date('Y');
$area = 'AUD';
$maximo = contratos_maximo_correlativo_registrado($pdo, $ejercicio, $area);
$preview = contratos_vista_previa_numero($pdo, $ejercicio, $area);
$esperado = contratos_formatear_numero($ejercicio, max(
    $maximo,
    (int) $pdo->query("SELECT COALESCE(MAX(ultimo_numero), 0) FROM contratos_secuencia WHERE ejercicio = {$ejercicio} AND area_codigo = 'AUD'")->fetchColumn()
) + 1, $area);

if ($preview !== $esperado) {
    fwrite(STDERR, "Vista previa incorrecta: {$preview}; se esperaba {$esperado}.\n");
    exit(1);
}

contratos_secuencia_ensure_table($pdo);
$pdo->beginTransaction();
try {
    $reservado = contratos_generar_numero_contrato($pdo, $ejercicio, 'Auditoria');
    $pdo->rollBack();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}

if ((int) substr($reservado, 10, 3) <= $maximo) {
    fwrite(STDERR, "El número reservado {$reservado} no supera el máximo existente {$maximo}.\n");
    exit(1);
}

echo "ContratoNumeracionTest OK\n";
