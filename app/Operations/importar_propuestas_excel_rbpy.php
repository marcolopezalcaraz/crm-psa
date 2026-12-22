<?php
/**
 * Importación única: propuestas del Excel Seguimiento_Propuestas_RBPY_v2.xlsx
 * Ejecutar únicamente por CLI con confirmación explícita.
 * Re-ejecutar es idempotente (referencia_excel).
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (!in_array('--run', $argv ?? [], true)) {
    fwrite(STDERR, "Uso: php app/Operations/importar_propuestas_excel_rbpy.php --run\n");
    exit(1);
}

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/oportunidades_campos_propuesta_helper.php';

oportunidades_campos_propuesta_ensure_schema($pdo);
contactos_cliente_ensure_schema($pdo);

const TC_DEFAULT = 6350.0;

function importar_extraer_email(string $raw): string
{
    if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $raw, $m)) {
        return strtolower($m[0]);
    }
    return trim(str_replace("'", '', $raw));
}

function importar_buscar_responsable(PDO $pdo, string $nombre): ?int
{
    $nombre = trim($nombre);
    if ($nombre === '') {
        return null;
    }
    $partes = preg_split('/\s+/', $nombre);
    $primero = $partes[0] ?? $nombre;
    $stmt = $pdo->prepare("SELECT id FROM users WHERE name LIKE ? OR name LIKE ? ORDER BY id LIMIT 1");
    $stmt->execute(['%' . $primero . '%', '%' . $nombre . '%']);
    $id = $stmt->fetchColumn();
    return $id ? (int) $id : null;
}

function importar_obtener_o_crear_prospecto(PDO $pdo, string $empresa, string $contacto, string $email, string $telefono, ?int $responsable_id): int
{
    $stmt = $pdo->prepare("SELECT id FROM clientes_potenciales WHERE empresa = ? OR nombre = ? LIMIT 1");
    $stmt->execute([$empresa, $empresa]);
    $id = $stmt->fetchColumn();
    if ($id) {
        return (int) $id;
    }

    $ruc = 'EXCEL-' . strtoupper(substr(md5($empresa . '|' . $contacto), 0, 12));
    $stmt = $pdo->prepare("
        INSERT INTO clientes_potenciales (
            ruc, nombre, empresa, email, telefono, fuente_contacto, fecha_contacto,
            estado, probabilidad_conversion, prioridad, etapa_venta, responsable_id, notas
        ) VALUES (?, ?, ?, ?, ?, 'Otro', CURDATE(), 'Contactado', 50, 'Media', 'Propuesta', ?, ?)
    ");
    $stmt->execute([
        $ruc,
        $contacto !== '' ? $contacto : $empresa,
        $empresa,
        $email,
        $telefono,
        $responsable_id,
        '[Import Excel RBPY] Prospecto creado automáticamente',
    ]);
    return (int) $pdo->lastInsertId();
}

function importar_agregar_contacto(PDO $pdo, int $prospecto_id, string $nombre, string $email, string $telefono): void
{
    if ($nombre === '' && $email === '') {
        return;
    }
    $stmt = $pdo->prepare("
        SELECT id FROM contactos_cliente
        WHERE cliente_id = ? AND tipo_entidad = 'prospecto' AND (email = ? OR nombre = ?)
        LIMIT 1
    ");
    $stmt->execute([$prospecto_id, $email, $nombre]);
    if ($stmt->fetchColumn()) {
        return;
    }
    $stmt = $pdo->prepare("
        INSERT INTO contactos_cliente (cliente_id, tipo_entidad, nombre, email, telefono, canal_preferido)
        VALUES (?, 'prospecto', ?, ?, ?, 'email')
    ");
    $stmt->execute([$prospecto_id, $nombre, $email, $telefono]);
}

function importar_primer_servicio_id(PDO $pdo): ?int
{
    $id = $pdo->query('SELECT id FROM servicios ORDER BY id ASC LIMIT 1')->fetchColumn();
    return $id ? (int) $id : null;
}

/** @return list<array<string,mixed>> */
function importar_filas_excel(): array
{
    return [];
}

$log = [];
$servicio_id = importar_primer_servicio_id($pdo);

try {
    $pdo->beginTransaction();
    foreach (importar_filas_excel() as $fila) {
        $ref = 'RBPY-v2-' . $fila['n'];
        $chk = $pdo->prepare('SELECT id FROM oportunidades WHERE referencia_excel = ?');
        $chk->execute([$ref]);
        if ($chk->fetchColumn()) {
            $log[] = "Omitida #{$fila['n']} (ya importada)";
            continue;
        }

        $responsable_id = importar_buscar_responsable($pdo, $fila['resp']);
        $email = importar_extraer_email($fila['email']);
        $prospecto_id = importar_obtener_o_crear_prospecto(
            $pdo,
            $fila['cliente'],
            $fila['contacto'],
            $email,
            $fila['tel'] === '-' ? '' : $fila['tel'],
            $responsable_id
        );
        importar_agregar_contacto($pdo, $prospecto_id, $fila['contacto'], $email, $fila['tel'] === '-' ? '' : $fila['tel']);

        $etapa = oportunidades_etapa_desde_estado_excel($fila['estado']);
        $prob = oportunidades_probabilidad_desde_etapa($etapa);
        $moneda = strtoupper($fila['moneda']);
        $valor_origen = (float) $fila['monto'];
        $valor_pyg = (float) $fila['pyg'];
        $tc = ($moneda === 'USD' && $valor_origen > 0) ? round($valor_pyg / $valor_origen, 4) : null;

        $titulo = 'Propuesta – ' . $fila['servicio'] . ' – ' . $fila['cliente'];
        if (strlen($titulo) > 120) {
            $titulo = substr($titulo, 0, 117) . '…';
        }

        $stmt = $pdo->prepare("
            INSERT INTO oportunidades (
                cliente_potencial_id, cliente_id, titulo, descripcion,
                valor_propuesto, moneda, tipo_cambio_usd_pyg, valor_moneda_origen,
                etapa, probabilidad, fecha_cierre_estimada, fecha_envio_propuesta, fecha_cierre_real,
                motivo_perdida, numero_propuesta, responsable_id, fuente_oportunidad, prioridad,
                notas, resumen, recomendacion, fecha_proximo_contacto, referencia_excel
            ) VALUES (
                ?, NULL, ?, ?,
                ?, ?, ?, ?,
                ?, ?, ?, ?, ?,
                ?, ?, ?, 'Prospecto', 'Media',
                ?, ?, ?, DATE_ADD(CURDATE(), INTERVAL 7 DAY), ?
            )
        ");
        $stmt->execute([
            $prospecto_id,
            $titulo,
            $fila['servicio'],
            $valor_pyg,
            $moneda,
            $tc,
            $valor_origen,
            $etapa,
            $prob,
            oportunidades_parse_fecha_excel($fila['f_est']),
            oportunidades_parse_fecha_excel($fila['f_envio']),
            oportunidades_parse_fecha_excel($fila['f_real']),
            trim($fila['motivo']) !== '' ? trim($fila['motivo']) : null,
            (int) $fila['n'],
            $responsable_id,
            '[Import Excel RBPY v2] Fila ' . $fila['n'],
            $fila['seg'],
            $fila['seg'],
            $ref,
        ]);
        $oid = (int) $pdo->lastInsertId();

        if ($servicio_id) {
            $pdo->prepare('INSERT IGNORE INTO oportunidades_servicios (oportunidad_id, servicio_id) VALUES (?, ?)')
                ->execute([$oid, $servicio_id]);
        }
        $log[] = "Importada #{$fila['n']} → oportunidad ID {$oid} ({$etapa})";
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    $log[] = 'ERROR: ' . $e->getMessage();
}

foreach ($log as $line) {
    echo $line . PHP_EOL;
}
exit(isset($log[count($log) - 1]) && str_starts_with($log[count($log) - 1], 'ERROR') ? 1 : 0);
