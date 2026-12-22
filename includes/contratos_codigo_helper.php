<?php
/**
 * Numeración automática de contratos: {ejercicio}-CONT-{seq:03d}-{area}
 * Ejemplo: 2025-CONT-001-OUT
 */

/** Etiqueta en formulario => sufijo en el número */
const CONTRATOS_AREAS_NEGOCIO = [
    'Auditoria'           => 'AUD',
    'Outsourcing'         => 'OUT',
    'Impuestos'           => 'IMP',
    'Legales'             => 'LEG',
    'Precio Transferencia'=> 'PTR',
];

function contratos_areas_negocio_opciones(): array {
    return array_keys(CONTRATOS_AREAS_NEGOCIO);
}

function contratos_area_negocio_es_valida(?string $areaNegocio): bool {
    return $areaNegocio !== null && array_key_exists(trim($areaNegocio), CONTRATOS_AREAS_NEGOCIO);
}

function contratos_codigo_desde_area_negocio(?string $areaNegocio): string {
    $areaNegocio = trim((string) $areaNegocio);
    if (array_key_exists($areaNegocio, CONTRATOS_AREAS_NEGOCIO)) {
        return CONTRATOS_AREAS_NEGOCIO[$areaNegocio];
    }
    return 'GEN';
}

/**
 * Columna area_negocio en contratos. Ejecutar fuera de transacción PDO.
 */
function contratos_ensure_area_negocio_column(PDO $pdo): void {
    static $done = false;
    if ($done) {
        return;
    }
    $col = $pdo->query("SHOW COLUMNS FROM contratos LIKE 'area_negocio'")->fetch();
    if (!$col) {
        $pdo->exec("
            ALTER TABLE contratos
            ADD COLUMN area_negocio VARCHAR(50) NULL DEFAULT NULL
            AFTER ejercicio
        ");
    }
    $done = true;
}

/**
 * Crear tabla de secuencia. Llamar fuera de una transacción PDO (DDL hace commit implícito en MySQL).
 */
function contratos_secuencia_ensure_table(PDO $pdo): void {
    static $done = false;
    if ($done) {
        return;
    }
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contratos_secuencia (
            ejercicio SMALLINT UNSIGNED NOT NULL,
            area_codigo VARCHAR(10) NOT NULL,
            ultimo_numero INT UNSIGNED NOT NULL DEFAULT 0,
            PRIMARY KEY (ejercicio, area_codigo)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $done = true;
}

/**
 * Columna codigo_area en categoría. Llamar fuera de transacción PDO si la columna aún no existe.
 */
function contratos_categoria_ensure_codigo_area(PDO $pdo): void {
    static $done = false;
    if ($done) {
        return;
    }
    $col = $pdo->query("SHOW COLUMNS FROM categoria LIKE 'codigo_area'")->fetch();
    if (!$col) {
        $pdo->exec("ALTER TABLE categoria ADD COLUMN codigo_area VARCHAR(10) NULL DEFAULT NULL AFTER nombre");
    }
    $done = true;
}

/**
 * Normaliza código de área (solo letras/números, mayúsculas, máx. 6).
 */
function contratos_codigo_area_sanitizar(string $codigo): string {
    $codigo = strtoupper(preg_replace('/[^A-Z0-9]/', '', trim($codigo)));
    if ($codigo === '') {
        return 'GEN';
    }
    return strlen($codigo) > 6 ? substr($codigo, 0, 6) : $codigo;
}

/**
 * Inferir código desde el nombre de la categoría si no tiene codigo_area.
 */
function contratos_codigo_area_desde_nombre_categoria(string $nombre): string {
    $n = strtoupper(trim($nombre));
    $map = [
        'OUTSOURCING' => 'OUT',
        'OUTSOURC' => 'OUT',
        'AUDITORIA' => 'AUD',
        'AUDITORÍA' => 'AUD',
        'IMPUESTOS' => 'IMP',
        'TRIBUTARIO' => 'TRI',
        'TRIBUTAR' => 'TRI',
        'CONSULTORIA' => 'CON',
        'CONSULTORÍA' => 'CON',
        'LEGAL' => 'LEG',
        'PRECIO TRANSFERENCIA' => 'PTR',
        'TRANSFERENCIA' => 'PTR',
        'NOMINA' => 'NOM',
        'NÓMINA' => 'NOM',
        'FINANZAS' => 'FIN',
    ];
    foreach ($map as $fragmento => $codigo) {
        if (strpos($n, $fragmento) !== false) {
            return $codigo;
        }
    }
    $limpia = preg_replace('/[^A-Z]/', '', $n);
    if (strlen($limpia) >= 3) {
        return substr($limpia, 0, 3);
    }
    return $limpia !== '' ? $limpia : 'GEN';
}

function contratos_codigo_area_desde_categoria(?string $codigoArea, string $nombreCategoria): string {
    if ($codigoArea !== null && trim($codigoArea) !== '') {
        return contratos_codigo_area_sanitizar($codigoArea);
    }
    return contratos_codigo_area_desde_nombre_categoria($nombreCategoria);
}

/**
 * Área principal según los servicios elegidos (categoría más frecuente).
 */
function contratos_resolver_area_codigo_desde_servicios(PDO $pdo, array $servicioIds): string {
    contratos_categoria_ensure_codigo_area($pdo);
    $ids = array_values(array_unique(array_filter(array_map('intval', $servicioIds))));
    if ($ids === []) {
        return 'GEN';
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("
        SELECT c.codigo_area, c.nombre AS categoria_nombre, COUNT(*) AS cnt
        FROM servicios s
        INNER JOIN categoria c ON s.categoria_id = c.id
        WHERE s.id IN ($placeholders)
        GROUP BY c.id, c.codigo_area, c.nombre
        ORDER BY cnt DESC, c.id ASC
        LIMIT 1
    ");
    $stmt->execute($ids);
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$fila) {
        return 'GEN';
    }
    return contratos_codigo_area_desde_categoria($fila['codigo_area'] ?? null, $fila['categoria_nombre'] ?? '');
}

function contratos_formatear_numero(int $ejercicio, int $secuencia, string $areaCodigo): string {
    return sprintf('%d-CONT-%03d-%s', $ejercicio, $secuencia, contratos_codigo_area_sanitizar($areaCodigo));
}

/**
 * Mayor correlativo que ya existe en contratos para el ejercicio y área.
 * Esto permite recuperar la secuencia después de importaciones o cargas históricas.
 */
function contratos_maximo_correlativo_registrado(PDO $pdo, int $ejercicio, string $areaCodigo): int {
    $area = contratos_codigo_area_sanitizar($areaCodigo);
    $patron = $ejercicio . '-CONT-%-' . $area;
    $stmt = $pdo->prepare("
        SELECT COALESCE(MAX(
            CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(numero_contrato, '-CONT-', -1), '-', 1) AS UNSIGNED)
        ), 0)
        FROM contratos
        WHERE numero_contrato LIKE ?
    ");
    $stmt->execute([$patron]);
    return (int) $stmt->fetchColumn();
}

/**
 * Eleva la tabla de secuencia hasta el mayor contrato existente, sin retrocederla.
 */
function contratos_sincronizar_secuencia(PDO $pdo, int $ejercicio, string $areaCodigo): void {
    contratos_secuencia_ensure_table($pdo);
    $area = contratos_codigo_area_sanitizar($areaCodigo);
    $maximo = contratos_maximo_correlativo_registrado($pdo, $ejercicio, $area);
    $stmt = $pdo->prepare("
        INSERT INTO contratos_secuencia (ejercicio, area_codigo, ultimo_numero)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE ultimo_numero = GREATEST(ultimo_numero, VALUES(ultimo_numero))
    ");
    $stmt->execute([$ejercicio, $area, $maximo]);
}

/**
 * Siguiente correlativo reservado (incrementa la secuencia). Usar dentro de transacción si es posible.
 */
function contratos_siguiente_correlativo(PDO $pdo, int $ejercicio, string $areaCodigo): int {
    contratos_secuencia_ensure_table($pdo);
    $area = contratos_codigo_area_sanitizar($areaCodigo);
    contratos_sincronizar_secuencia($pdo, $ejercicio, $area);

    $stmt = $pdo->prepare("
        INSERT INTO contratos_secuencia (ejercicio, area_codigo, ultimo_numero)
        VALUES (?, ?, 1)
        ON DUPLICATE KEY UPDATE ultimo_numero = LAST_INSERT_ID(ultimo_numero + 1)
    ");
    $stmt->execute([$ejercicio, $area]);

    $n = (int) $pdo->lastInsertId();
    return $n > 0 ? $n : 1;
}

/**
 * Vista previa sin consumir correlativo.
 */
function contratos_vista_previa_numero(PDO $pdo, int $ejercicio, string $areaCodigo): string {
    contratos_secuencia_ensure_table($pdo);
    $area = contratos_codigo_area_sanitizar($areaCodigo);
    $stmt = $pdo->prepare("SELECT ultimo_numero FROM contratos_secuencia WHERE ejercicio = ? AND area_codigo = ?");
    $stmt->execute([$ejercicio, $area]);
    $ultimoSecuencia = (int) ($stmt->fetchColumn() ?: 0);
    $ultimo = max($ultimoSecuencia, contratos_maximo_correlativo_registrado($pdo, $ejercicio, $area));
    return contratos_formatear_numero($ejercicio, $ultimo + 1, $area);
}

/**
 * Genera número único listo para guardar (área de negocio del formulario).
 */
function contratos_generar_numero_contrato(PDO $pdo, int $ejercicio, string $areaNegocio): string {
    if ($ejercicio < 2000 || $ejercicio > 2100) {
        $ejercicio = (int) date('Y');
    }
    $area = contratos_codigo_desde_area_negocio($areaNegocio);
    $secuencia = contratos_siguiente_correlativo($pdo, $ejercicio, $area);
    return contratos_formatear_numero($ejercicio, $secuencia, $area);
}
