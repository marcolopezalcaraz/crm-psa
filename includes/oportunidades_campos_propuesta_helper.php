<?php
/**
 * Campos adicionales de seguimiento comercial (alineados al Excel de propuestas).
 * Las etapas del pipeline (Prospección, Propuesta, etc.) no se modifican aquí.
 */

function oportunidades_campos_propuesta_ensure_schema(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }

    $columnas = [
        'moneda' => "ALTER TABLE oportunidades ADD COLUMN moneda ENUM('PYG','USD') NOT NULL DEFAULT 'PYG' AFTER valor_propuesto",
        'tipo_cambio_usd_pyg' => 'ALTER TABLE oportunidades ADD COLUMN tipo_cambio_usd_pyg DECIMAL(12,4) NULL AFTER moneda',
        'valor_moneda_origen' => 'ALTER TABLE oportunidades ADD COLUMN valor_moneda_origen DECIMAL(18,2) NULL AFTER tipo_cambio_usd_pyg',
        'fecha_envio_propuesta' => 'ALTER TABLE oportunidades ADD COLUMN fecha_envio_propuesta DATE NULL AFTER fecha_cierre_estimada',
        'fecha_cierre_real' => 'ALTER TABLE oportunidades ADD COLUMN fecha_cierre_real DATE NULL AFTER fecha_envio_propuesta',
        'motivo_perdida' => 'ALTER TABLE oportunidades ADD COLUMN motivo_perdida VARCHAR(255) NULL AFTER fecha_cierre_real',
        'referencia_excel' => 'ALTER TABLE oportunidades ADD COLUMN referencia_excel VARCHAR(64) NULL AFTER motivo_perdida',
        'numero_propuesta' => 'ALTER TABLE oportunidades ADD COLUMN numero_propuesta INT UNSIGNED NULL AFTER referencia_excel',
    ];

    foreach ($columnas as $col => $sql) {
        $stmt = $pdo->query("SHOW COLUMNS FROM oportunidades LIKE " . $pdo->quote($col));
        if (!$stmt->fetch()) {
            $pdo->exec($sql);
        }
    }

    $idx = $pdo->query("SHOW INDEX FROM oportunidades WHERE Key_name = 'uq_oportunidades_referencia_excel'")->fetch();
    if (!$idx) {
        try {
            $pdo->exec('CREATE UNIQUE INDEX uq_oportunidades_referencia_excel ON oportunidades (referencia_excel)');
        } catch (PDOException $e) {
            // Índice único puede fallar si hay duplicados previos; no bloquear la app.
        }
    }

    $idxNum = $pdo->query("SHOW INDEX FROM oportunidades WHERE Key_name = 'uq_oportunidades_numero_propuesta'")->fetch();
    if (!$idxNum) {
        try {
            $pdo->exec('CREATE UNIQUE INDEX uq_oportunidades_numero_propuesta ON oportunidades (numero_propuesta)');
        } catch (PDOException $e) {
            // Puede fallar si hay duplicados; corregir datos y reintentar.
        }
    }

    oportunidades_backfill_numero_propuesta($pdo);
    oportunidades_reparar_montos_pyg($pdo);
    oportunidades_propuestas_config_ensure_schema($pdo);

    $done = true;
}

/** Corrige valor_propuesto desincronizado en oportunidades PYG. */
function oportunidades_reparar_montos_pyg(PDO $pdo): void
{
    static $reparado = false;
    if ($reparado) {
        return;
    }
    $pdo->exec("
        UPDATE oportunidades
        SET valor_propuesto = valor_moneda_origen,
            tipo_cambio_usd_pyg = NULL
        WHERE moneda = 'PYG'
          AND valor_moneda_origen IS NOT NULL
          AND ABS(valor_propuesto - valor_moneda_origen) > 1
    ");
    $reparado = true;
}

function oportunidades_propuestas_config_ensure_schema(PDO $pdo): void
{
    static $cfgDone = false;
    if ($cfgDone) {
        return;
    }
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS oportunidades_propuestas_config (
            clave VARCHAR(64) NOT NULL PRIMARY KEY,
            valor VARCHAR(255) NOT NULL,
            actualizado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM oportunidades_propuestas_config WHERE clave = 'tipo_cambio_usd_pyg'");
    $stmt->execute();
    if (!(int) $stmt->fetchColumn()) {
        $ins = $pdo->prepare("INSERT INTO oportunidades_propuestas_config (clave, valor) VALUES ('tipo_cambio_usd_pyg', '6350')");
        $ins->execute();
    }
    $cfgDone = true;
}

function oportunidades_propuestas_get_tc(PDO $pdo): float
{
    oportunidades_propuestas_config_ensure_schema($pdo);
    $stmt = $pdo->query("SELECT valor FROM oportunidades_propuestas_config WHERE clave = 'tipo_cambio_usd_pyg' LIMIT 1");
    $v = (float) ($stmt->fetchColumn() ?: 6350);
    return $v > 0 ? $v : 6350.0;
}

function oportunidades_propuestas_guardar_tc(PDO $pdo, float $tc): void
{
    oportunidades_propuestas_config_ensure_schema($pdo);
    $tc = max(1, round($tc, 4));
    $stmt = $pdo->prepare("
        INSERT INTO oportunidades_propuestas_config (clave, valor, actualizado_en)
        VALUES ('tipo_cambio_usd_pyg', ?, NOW())
        ON DUPLICATE KEY UPDATE valor = VALUES(valor), actualizado_en = NOW()
    ");
    $stmt->execute([(string) $tc]);
}

/** Filtro base del módulo Propuestas (seguimiento comercial / Excel). */
function oportunidades_propuestas_sql_where_base(bool $historicas = false): string
{
    $estado = $historicas ? "o.estado_seguimiento = 'Histórica'" : "o.estado_seguimiento <> 'Histórica'";
    return "(o.etapa = 'Propuesta' OR o.referencia_excel IS NOT NULL) AND {$estado}";
}

/** Propuestas/oportunidades de seguimiento aún no cerradas. */
function oportunidades_propuestas_sql_etapas_abiertas(): string
{
    return "o.etapa NOT IN ('Cerrado Ganado', 'Cerrado Perdido') AND o.estado_seguimiento = 'Activa'";
}

/**
 * Contadores para la tarjeta Alertas del dashboard principal.
 *
 * @return array{propuestas_vencidas:int,propuestas_por_vencer:int}
 */
function oportunidades_propuestas_contar_alertas_dashboard(PDO $pdo): array
{
    $where = oportunidades_propuestas_sql_where_base();
    $abiertas = oportunidades_propuestas_sql_etapas_abiertas();

    $vencidas = (int) $pdo->query("
        SELECT COUNT(*) FROM oportunidades o
        WHERE {$where}
          AND {$abiertas}
          AND o.fecha_cierre_estimada IS NOT NULL
          AND o.fecha_cierre_estimada < CURDATE()
    ")->fetchColumn();

    $porVencer = (int) $pdo->query("
        SELECT COUNT(*) FROM oportunidades o
        WHERE {$where}
          AND {$abiertas}
          AND o.fecha_cierre_estimada IS NOT NULL
          AND o.fecha_cierre_estimada >= CURDATE()
          AND o.fecha_cierre_estimada <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ")->fetchColumn();

    return [
        'propuestas_vencidas' => $vencidas,
        'propuestas_por_vencer' => $porVencer,
    ];
}

/**
 * Cotización USD del día (referencial, con caché en BD).
 *
 * @return array{ok:bool,valor:?float,fecha_display:string,fuente:string,error:?string,stale:bool}
 */
function oportunidades_propuestas_cotizacion_usd_dia(PDO $pdo, bool $forzar_actualizacion = false): array
{
    oportunidades_propuestas_config_ensure_schema($pdo);
    $clave = 'cotizacion_usd_dia_json';
    $ttlSegundos = 4 * 3600;

    if (!$forzar_actualizacion) {
        $stmt = $pdo->prepare('SELECT valor, actualizado_en FROM oportunidades_propuestas_config WHERE clave = ? LIMIT 1');
        $stmt->execute([$clave]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['valor'])) {
            $cache = json_decode((string) $row['valor'], true);
            $ts = isset($cache['fetched_at']) ? strtotime((string) $cache['fetched_at']) : strtotime((string) $row['actualizado_en']);
            if (is_array($cache) && !empty($cache['valor']) && $ts && (time() - $ts) < $ttlSegundos) {
                return oportunidades_propuestas_normalizar_cotizacion_respuesta($cache, false);
            }
        }
    }

    $fetch = oportunidades_propuestas_fetch_cotizacion_usd_api();
    if ($fetch['ok']) {
        $payload = json_encode($fetch, JSON_UNESCAPED_UNICODE);
        $stmt = $pdo->prepare("
            INSERT INTO oportunidades_propuestas_config (clave, valor, actualizado_en)
            VALUES (?, ?, NOW())
            ON DUPLICATE KEY UPDATE valor = VALUES(valor), actualizado_en = NOW()
        ");
        $stmt->execute([$clave, $payload]);
        return oportunidades_propuestas_normalizar_cotizacion_respuesta($fetch, false);
    }

    $stmt = $pdo->prepare('SELECT valor FROM oportunidades_propuestas_config WHERE clave = ? LIMIT 1');
    $stmt->execute([$clave]);
    $valor = $stmt->fetchColumn();
    if ($valor) {
        $cache = json_decode((string) $valor, true);
        if (is_array($cache) && !empty($cache['valor'])) {
            $cache['error'] = $fetch['error'] ?? 'No se pudo actualizar; mostrando último valor guardado.';
            return oportunidades_propuestas_normalizar_cotizacion_respuesta($cache, true);
        }
    }

    $fallback = oportunidades_propuestas_get_tc($pdo);
    return [
        'ok' => false,
        'valor' => $fallback,
        'fecha_display' => date('d/m/Y H:i'),
        'fuente' => 'Valor de respaldo (config. interna)',
        'error' => $fetch['error'] ?? 'Sin conexión al proveedor de cotización',
        'stale' => true,
    ];
}

/**
 * @return array{ok:bool,valor:float,fuente:string,fetched_at:string,error?:string}
 */
function oportunidades_propuestas_fetch_cotizacion_usd_api(): array
{
    $url = 'https://open.er-api.com/v6/latest/USD';
    $json = null;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $json = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code !== 200 || $json === false) {
            $json = null;
        }
    }

    if ($json === null) {
        $ctx = stream_context_create([
            'http' => ['timeout' => 12, 'header' => "Accept: application/json\r\n"],
        ]);
        $json = @file_get_contents($url, false, $ctx);
    }

    if ($json === false || $json === null || $json === '') {
        return ['ok' => false, 'valor' => 0, 'fuente' => '', 'fetched_at' => '', 'error' => 'No se pudo consultar la cotización'];
    }

    $data = json_decode($json, true);
    $pyg = isset($data['rates']['PYG']) ? (float) $data['rates']['PYG'] : 0;
    if ($pyg <= 0) {
        return ['ok' => false, 'valor' => 0, 'fuente' => '', 'fetched_at' => '', 'error' => 'Respuesta inválida del proveedor'];
    }

    return [
        'ok' => true,
        'valor' => round($pyg, 0),
        'fuente' => 'Referencial internacional (open.er-api.com)',
        'fetched_at' => date('Y-m-d H:i:s'),
    ];
}

/**
 * @param array<string,mixed> $data
 * @return array{ok:bool,valor:?float,fecha_display:string,fuente:string,error:?string,stale:bool}
 */
function oportunidades_propuestas_normalizar_cotizacion_respuesta(array $data, bool $stale): array
{
    $fetched = (string) ($data['fetched_at'] ?? '');
    $ts = $fetched !== '' ? strtotime($fetched) : false;
    return [
        'ok' => !empty($data['ok']),
        'valor' => isset($data['valor']) ? (float) $data['valor'] : null,
        'fecha_display' => $ts ? date('d/m/Y H:i', $ts) : date('d/m/Y H:i'),
        'fuente' => (string) ($data['fuente'] ?? ''),
        'error' => isset($data['error']) ? (string) $data['error'] : null,
        'stale' => $stale,
    ];
}

/**
 * Rellena N° desde importación Excel (RBPY-v2-12 → 12).
 */
function oportunidades_backfill_numero_propuesta(PDO $pdo): void
{
    $pdo->exec("
        UPDATE oportunidades
        SET numero_propuesta = CAST(SUBSTRING_INDEX(referencia_excel, '-', -1) AS UNSIGNED)
        WHERE referencia_excel LIKE 'RBPY-v2-%'
          AND numero_propuesta IS NULL
          AND SUBSTRING_INDEX(referencia_excel, '-', -1) REGEXP '^[0-9]+$'
    ");
}

function oportunidades_secuencia_ensure_schema(PDO $pdo): void
{
    $existe = $pdo->query("SHOW TABLES LIKE 'oportunidades_secuencia'")->fetchColumn();
    if (!$existe) $pdo->exec("
        CREATE TABLE IF NOT EXISTS oportunidades_secuencia (
            id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
            ultimo_numero INT UNSIGNED NOT NULL DEFAULT 0,
            actualizado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
}

/** Siguiente N° correlativo de propuesta (1, 2, 3… como en el Excel). */
function oportunidades_siguiente_numero_propuesta(PDO $pdo): int
{
    oportunidades_secuencia_ensure_schema($pdo);
    $propia = !$pdo->inTransaction();
    if ($propia) $pdo->beginTransaction();
    try {
        $maximo = (int) $pdo->query('SELECT COALESCE(MAX(numero_propuesta), 0) FROM oportunidades')->fetchColumn();
        $pdo->prepare('INSERT INTO oportunidades_secuencia (id, ultimo_numero) VALUES (1, ?) ON DUPLICATE KEY UPDATE ultimo_numero = GREATEST(ultimo_numero, VALUES(ultimo_numero))')->execute([$maximo]);
        $actual = (int) $pdo->query('SELECT ultimo_numero FROM oportunidades_secuencia WHERE id=1 FOR UPDATE')->fetchColumn();
        $siguiente = max($actual, $maximo) + 1;
        $pdo->prepare('UPDATE oportunidades_secuencia SET ultimo_numero=? WHERE id=1')->execute([$siguiente]);
        if ($propia) $pdo->commit();
        return $siguiente;
    } catch (Throwable $e) {
        if ($propia && $pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

/**
 * Asigna N° si la oportunidad entra al seguimiento de propuestas y aún no tiene número.
 */
function oportunidades_resolver_numero_propuesta(PDO $pdo, string $etapa, ?int $numero_existente = null, ?int $numero_forzado = null): ?int
{
    if ($numero_forzado !== null && $numero_forzado > 0) {
        return $numero_forzado;
    }
    if ($numero_existente !== null && (int) $numero_existente > 0) {
        return (int) $numero_existente;
    }
    $etapas_con_numero = ['Propuesta', 'Negociación', 'Cerrado Ganado', 'Cerrado Perdido'];
    if (!in_array($etapa, $etapas_con_numero, true)) {
        return null;
    }
    return oportunidades_siguiente_numero_propuesta($pdo);
}

/**
 * Normaliza monto desde Excel (puntos de miles, espacios).
 */
function oportunidades_parse_monto_excel(?string $raw): ?float
{
    if ($raw === null || trim($raw) === '') {
        return null;
    }
    $s = preg_replace('/[^\d,.-]/', '', trim($raw));
    if ($s === '' || $s === null) {
        return null;
    }
    $s = str_replace('.', '', $s);
    $s = str_replace(',', '.', $s);
    return is_numeric($s) ? (float) $s : null;
}

/**
 * Parsea fechas del Excel (dd/mm/yyyy o m/d/yyyy).
 */
function oportunidades_parse_fecha_excel(?string $raw): ?string
{
    $raw = trim((string) $raw);
    if ($raw === '') {
        return null;
    }
    foreach (['d/m/Y', 'j/n/Y', 'm/d/Y', 'n/j/Y', 'Y-m-d'] as $fmt) {
        $dt = DateTime::createFromFormat($fmt, $raw);
        if ($dt instanceof DateTime) {
            return $dt->format('Y-m-d');
        }
    }
    $ts = strtotime($raw);
    return $ts ? date('Y-m-d', $ts) : null;
}

/**
 * Estado del Excel → etapa del CRM (sin alterar opciones del sistema).
 */
function oportunidades_etapa_desde_estado_excel(string $estado): string
{
    $e = strtolower(trim($estado));
    if ($e === 'perdida' || $e === 'pérdida') {
        return 'Cerrado Perdido';
    }
    if ($e === 'ganada') {
        return 'Cerrado Ganado';
    }
    if ($e === 'en proceso') {
        return 'Negociación';
    }
    if ($e === 'vencida') {
        return 'Propuesta';
    }
    return 'Propuesta';
}

function oportunidades_probabilidad_desde_etapa(string $etapa): int
{
    $map = [
        'Prospección' => 15,
        'Calificación' => 30,
        'Propuesta' => 50,
        'Negociación' => 75,
        'Cerrado Ganado' => 100,
        'Cerrado Perdido' => 0,
    ];
    return $map[$etapa] ?? 50;
}

/**
 * Convierte texto con formato paraguayo (1.000.000 o 1.234,56) a número.
 */
function oportunidades_parse_numero_monto($raw): ?float
{
    if ($raw === null || $raw === '') {
        return null;
    }

    $s = trim((string) $raw);
    if ($s === '') {
        return null;
    }

    $s = str_replace(["\xc2\xa0", ' '], '', $s);

    $lastComma = strrpos($s, ',');
    $lastDot = strrpos($s, '.');

    if ($lastComma !== false && ($lastDot === false || $lastComma > $lastDot)) {
        $s = str_replace('.', '', $s);
        $s = str_replace(',', '.', $s);
    } elseif (substr_count($s, '.') > 1 || preg_match('/\.\d{3}$/', $s)) {
        $s = str_replace('.', '', $s);
    }

    $s = preg_replace('/[^\d.]/', '', $s);
    if ($s === '' || $s === '.') {
        return null;
    }

    return (float) $s;
}

/** Valor numérico del importe en la moneda de la propuesta. */
function oportunidades_importe_moneda_origen(array $row): float
{
    $moneda = strtoupper((string) ($row['moneda'] ?? 'PYG'));
    $pyg = (float) ($row['valor_propuesto'] ?? 0);
    $origen = isset($row['valor_moneda_origen']) && $row['valor_moneda_origen'] !== ''
        ? (float) $row['valor_moneda_origen']
        : $pyg;

    if ($moneda === 'PYG') {
        return $origen > 0 ? $origen : $pyg;
    }

    return $origen;
}

/** Equivalente en guaraníes para mostrar en formularios. */
function oportunidades_equivalente_pyg_fila(array $row): float
{
    $moneda = strtoupper((string) ($row['moneda'] ?? 'PYG'));
    if ($moneda === 'PYG') {
        return oportunidades_importe_moneda_origen($row);
    }

    return (float) ($row['valor_propuesto'] ?? 0);
}

/**
 * @return array{moneda:string,tipo_cambio_usd_pyg:?float,valor_moneda_origen:?float,valor_propuesto:?float,fecha_envio_propuesta:?string,fecha_cierre_real:?string,motivo_perdida:?string}
 */
function oportunidades_campos_propuesta_desde_post(array $post): array
{
    $moneda = strtoupper(trim((string) ($post['moneda'] ?? 'PYG')));
    if (!in_array($moneda, ['PYG', 'USD'], true)) {
        $moneda = 'PYG';
    }

    $tcRaw = trim((string) ($post['tipo_cambio_usd_pyg'] ?? ''));
    $tipo_cambio = $tcRaw !== '' ? oportunidades_parse_numero_monto($tcRaw) : null;

    $origenRaw = $post['valor_moneda_origen'] ?? $post['valor_propuesto'] ?? '';
    $valor_moneda_origen = oportunidades_parse_numero_monto($origenRaw);

    $valor_propuesto = $valor_moneda_origen;
    if ($moneda === 'USD' && $valor_moneda_origen !== null) {
        $tc = ($tipo_cambio !== null && $tipo_cambio > 0) ? $tipo_cambio : 6350.0;
        $valor_propuesto = round($valor_moneda_origen * $tc, 0);
        if ($tipo_cambio === null) {
            $tipo_cambio = $tc;
        }
    } elseif ($moneda === 'PYG') {
        $tipo_cambio = null;
        $valor_propuesto = $valor_moneda_origen;
    }

    return [
        'moneda' => $moneda,
        'tipo_cambio_usd_pyg' => $moneda === 'USD' ? $tipo_cambio : null,
        'valor_moneda_origen' => $valor_moneda_origen,
        'valor_propuesto' => $valor_propuesto,
        'fecha_envio_propuesta' => !empty($post['fecha_envio_propuesta']) ? $post['fecha_envio_propuesta'] : null,
        'fecha_cierre_real' => !empty($post['fecha_cierre_real']) ? $post['fecha_cierre_real'] : null,
        'motivo_perdida' => trim((string) ($post['motivo_perdida'] ?? '')) ?: null,
    ];
}

function oportunidades_formatear_valor_propuesta(array $row): string
{
    $moneda = strtoupper((string) ($row['moneda'] ?? 'PYG'));
    $pyg = oportunidades_equivalente_pyg_fila($row);
    $origen = oportunidades_importe_moneda_origen($row);

    if ($moneda === 'USD' && $origen > 0) {
        $tc = isset($row['tipo_cambio_usd_pyg']) ? (float) $row['tipo_cambio_usd_pyg'] : null;
        $usd = number_format($origen, 0, ',', '.');
        $pygTxt = number_format($pyg, 0, ',', '.');
        $extra = $tc ? ' (TC ' . number_format($tc, 0, ',', '.') . ')' : '';
        return 'USD ' . $usd . ' · ' . $pygTxt . ' ₲' . $extra;
    }

    return number_format($pyg, 0, ',', '.') . ' ₲';
}

/** Importe en moneda de la propuesta (columna Excel: Importe Presupuestado). */
function oportunidades_formatear_importe_presupuestado(array $row): string
{
    $moneda = strtoupper((string) ($row['moneda'] ?? 'PYG'));
    $origen = oportunidades_importe_moneda_origen($row);

    if ($moneda === 'USD') {
        return number_format($origen, 0, ',', '.');
    }

    return number_format($origen, 0, ',', '.');
}

/** Equivalente en guaraníes (columna Excel: Importe en PYG). */
function oportunidades_formatear_importe_pyg(array $row): string
{
    $pyg = (float) ($row['valor_propuesto'] ?? 0);
    return number_format($pyg, 0, ',', '.') . ' Gs.';
}
