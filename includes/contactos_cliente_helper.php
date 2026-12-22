<?php
/**
 * Contactos vinculados a clientes o prospectos (mismo cliente_id, distinto tipo_entidad).
 */

const CONTACTOS_ENTIDAD_CLIENTE = 'cliente';
const CONTACTOS_ENTIDAD_PROSPECTO = 'prospecto';

/**
 * Normaliza tipo desde formularios (potencial / prospecto / cliente).
 */
function contactos_cliente_tipo_desde_formulario(string $tipo): string {
    $t = strtolower(trim($tipo));
    if (in_array($t, ['potencial', 'prospecto', 'cliente_potencial'], true)) {
        return CONTACTOS_ENTIDAD_PROSPECTO;
    }
    return CONTACTOS_ENTIDAD_CLIENTE;
}

/**
 * Añade tipo_entidad y reasigna filas existentes (una vez por proceso).
 */
function contactos_cliente_ensure_schema(PDO $pdo): void {
    static $done = false;
    if ($done) {
        return;
    }

    try {
        $cols = $pdo->query("SHOW COLUMNS FROM contactos_cliente LIKE 'tipo_entidad'")->fetch();
        if (!$cols) {
            $pdo->exec("
                ALTER TABLE contactos_cliente
                ADD COLUMN tipo_entidad ENUM('cliente','prospecto') NULL
                AFTER cliente_id
            ");
        }

        // Solo en clientes (sin prospecto con el mismo id)
        $pdo->exec("
            UPDATE contactos_cliente c
            INNER JOIN clientes cl ON c.cliente_id = cl.id
            LEFT JOIN clientes_potenciales cp ON c.cliente_id = cp.id
            SET c.tipo_entidad = 'cliente'
            WHERE c.tipo_entidad IS NULL AND cp.id IS NULL
        ");

        // Solo en prospectos
        $pdo->exec("
            UPDATE contactos_cliente c
            INNER JOIN clientes_potenciales cp ON c.cliente_id = cp.id
            LEFT JOIN clientes cl ON c.cliente_id = cl.id
            SET c.tipo_entidad = 'prospecto'
            WHERE c.tipo_entidad IS NULL AND cl.id IS NULL
        ");

        // Mismo id en ambas tablas: los contactos importados pertenecen al cliente.
        $pdo->exec("
            UPDATE contactos_cliente c
            INNER JOIN clientes cl ON c.cliente_id = cl.id
            INNER JOIN clientes_potenciales cp ON c.cliente_id = cp.id
            SET c.tipo_entidad = 'cliente'
            WHERE c.tipo_entidad IS NULL
        ");

        $pdo->exec("
            UPDATE contactos_cliente SET tipo_entidad = 'cliente' WHERE tipo_entidad IS NULL
        ");

        $colMeta = $pdo->query("SHOW COLUMNS FROM contactos_cliente LIKE 'tipo_entidad'")->fetch(PDO::FETCH_ASSOC);
        if ($colMeta && strtoupper((string) ($colMeta['Null'] ?? '')) === 'YES') {
            $pdo->exec("
                ALTER TABLE contactos_cliente
                MODIFY COLUMN tipo_entidad ENUM('cliente','prospecto') NOT NULL DEFAULT 'cliente'
            ");
        }

        $idx = $pdo->query("SHOW INDEX FROM contactos_cliente WHERE Key_name = 'idx_contactos_tipo_entidad'")->fetch();
        if (!$idx) {
            $pdo->exec("
                CREATE INDEX idx_contactos_tipo_entidad ON contactos_cliente (tipo_entidad, cliente_id)
            ");
        }
    } catch (Throwable $e) {
        error_log('contactos_cliente_ensure_schema: ' . $e->getMessage());
    }

    $done = true;
}

/**
 * Lista contactos de un cliente o prospecto.
 *
 * @return array<int, array<string, mixed>>
 */
function contactos_cliente_listar(PDO $pdo, int $entidadId, string $tipoEntidad): array {
    contactos_cliente_ensure_schema($pdo);
    if ($entidadId < 1 || !in_array($tipoEntidad, [CONTACTOS_ENTIDAD_CLIENTE, CONTACTOS_ENTIDAD_PROSPECTO], true)) {
        return [];
    }
    $stmt = $pdo->prepare("
        SELECT * FROM contactos_cliente
        WHERE cliente_id = ? AND tipo_entidad = ?
        ORDER BY nombre ASC, id ASC
    ");
    $stmt->execute([$entidadId, $tipoEntidad]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

/**
 * Lista contactos y, si no hay filas en contactos_cliente, usa datos principales de la ficha.
 *
 * @return array<int, array<string, mixed>>
 */
function contactos_cliente_listar_con_fallback(PDO $pdo, int $entidadId, string $tipoEntidad): array {
    $contactos = contactos_cliente_listar($pdo, $entidadId, $tipoEntidad);
    if (!empty($contactos)) {
        return $contactos;
    }

    if ($tipoEntidad === CONTACTOS_ENTIDAD_PROSPECTO) {
        $stmt = $pdo->prepare('SELECT nombre, empresa, email, telefono FROM clientes_potenciales WHERE id = ? LIMIT 1');
        $stmt->execute([$entidadId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $nombreContacto = trim((string) ($row['nombre'] ?? ''));
        if ($nombreContacto === '') {
            $nombreContacto = trim((string) ($row['empresa'] ?? ''));
        }
        if ($row && ($nombreContacto !== '' || trim((string) ($row['email'] ?? '')) !== '' || trim((string) ($row['telefono'] ?? '')) !== '')) {
            return [[
                'nombre' => $nombreContacto,
                'cargo' => '',
                'email' => trim((string) ($row['email'] ?? '')),
                'telefono' => trim((string) ($row['telefono'] ?? '')),
                'canal_preferido' => 'email',
                'notas' => '',
            ]];
        }
        return [];
    }

    $stmt = $pdo->prepare('SELECT nombre, contacto, email, telefono FROM clientes WHERE id = ? LIMIT 1');
    $stmt->execute([$entidadId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        return [];
    }

    $nombreContacto = trim((string) ($row['contacto'] ?? ''));
    if ($nombreContacto === '') {
        $nombreContacto = trim((string) ($row['nombre'] ?? ''));
    }
    if ($nombreContacto === '' && trim((string) ($row['email'] ?? '')) === '') {
        return [];
    }

    return [[
        'nombre' => $nombreContacto,
        'cargo' => '',
        'email' => trim((string) ($row['email'] ?? '')),
        'telefono' => trim((string) ($row['telefono'] ?? '')),
        'canal_preferido' => 'email',
        'notas' => '',
    ]];
}

/**
 * Reemplaza todos los contactos de la entidad (editar cliente / prospecto).
 */
function contactos_cliente_sync_desde_post(PDO $pdo, int $entidadId, string $tipoEntidad, array $post): void {
    contactos_cliente_ensure_schema($pdo);
    if ($entidadId < 1 || !in_array($tipoEntidad, [CONTACTOS_ENTIDAD_CLIENTE, CONTACTOS_ENTIDAD_PROSPECTO], true)) {
        return;
    }

    $pdo->prepare("DELETE FROM contactos_cliente WHERE cliente_id = ? AND tipo_entidad = ?")
        ->execute([$entidadId, $tipoEntidad]);

    contactos_cliente_agregar_desde_post($pdo, $entidadId, $tipoEntidad, $post);
}

/**
 * Agrega contactos desde el POST sin borrar los existentes (oportunidades).
 */
function contactos_cliente_agregar_desde_post(PDO $pdo, int $entidadId, string $tipoEntidad, array $post): void {
    contactos_cliente_ensure_schema($pdo);
    if ($entidadId < 1 || !in_array($tipoEntidad, [CONTACTOS_ENTIDAD_CLIENTE, CONTACTOS_ENTIDAD_PROSPECTO], true)) {
        return;
    }
    if (!isset($post['contactos_nombre']) || !is_array($post['contactos_nombre'])) {
        return;
    }

    $nombres   = $post['contactos_nombre'];
    $cargos    = $post['contactos_cargo'] ?? [];
    $emails    = $post['contactos_email'] ?? [];
    $telefonos = $post['contactos_telefono'] ?? [];
    $canales   = $post['contactos_canal_preferido'] ?? [];
    $notas     = $post['contactos_notas'] ?? [];

    $sql = "INSERT INTO contactos_cliente (cliente_id, tipo_entidad, nombre, cargo, email, telefono, canal_preferido, notas)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    $stmtExisteEmail = $pdo->prepare("
        SELECT id FROM contactos_cliente
        WHERE cliente_id = ? AND tipo_entidad = ? AND LOWER(TRIM(email)) = LOWER(?)
        LIMIT 1
    ");
    $stmtExisteNombre = $pdo->prepare("
        SELECT id FROM contactos_cliente
        WHERE cliente_id = ? AND tipo_entidad = ? AND LOWER(TRIM(nombre)) = LOWER(?)
        LIMIT 1
    ");

    for ($i = 0, $n = count($nombres); $i < $n; $i++) {
        $nombre = trim((string) $nombres[$i]);
        if ($nombre === '') {
            continue;
        }
        $email = isset($emails[$i]) ? trim((string) $emails[$i]) : '';
        if ($email !== '') {
            $stmtExisteEmail->execute([$entidadId, $tipoEntidad, $email]);
            if ($stmtExisteEmail->fetchColumn()) {
                continue;
            }
        } else {
            $stmtExisteNombre->execute([$entidadId, $tipoEntidad, $nombre]);
            if ($stmtExisteNombre->fetchColumn()) {
                continue;
            }
        }
        $stmt->execute([
            $entidadId,
            $tipoEntidad,
            $nombre,
            isset($cargos[$i]) ? trim((string) $cargos[$i]) : null,
            $email !== '' ? $email : null,
            isset($telefonos[$i]) ? trim((string) $telefonos[$i]) : null,
            isset($canales[$i]) ? trim((string) $canales[$i]) : 'email',
            isset($notas[$i]) ? trim((string) $notas[$i]) : null,
        ]);
    }
}
