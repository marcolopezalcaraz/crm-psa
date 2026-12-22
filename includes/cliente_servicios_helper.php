<?php
/**
 * Servicios asignados a clientes (tabla cliente_servicios).
 */

/**
 * Vincula un servicio al cliente si aún no existe (idempotente).
 */
function cliente_servicios_vincular(PDO $pdo, int $clienteId, int $servicioId): bool {
    if ($clienteId < 1 || $servicioId < 1) {
        return false;
    }

    $stmt = $pdo->prepare('
        INSERT IGNORE INTO cliente_servicios (cliente_id, servicio_id)
        VALUES (?, ?)
    ');
    $stmt->execute([$clienteId, $servicioId]);

    return $stmt->rowCount() > 0;
}

/**
 * Agrega al cliente los servicios indicados (sin quitar los existentes).
 *
 * @param array<int|string> $servicioIds
 * @return int Cantidad de vínculos nuevos creados
 */
function cliente_servicios_sincronizar_desde_ids(PDO $pdo, int $clienteId, array $servicioIds): int {
    if ($clienteId < 1 || empty($servicioIds)) {
        return 0;
    }

    $agregados = 0;
    foreach ($servicioIds as $servicioId) {
        $servicioId = (int) $servicioId;
        if ($servicioId < 1) {
            continue;
        }
        if (cliente_servicios_vincular($pdo, $clienteId, $servicioId)) {
            $agregados++;
        }
    }

    return $agregados;
}

/**
 * Copia al cliente todos los servicios de sus contratos (contratos_servicios).
 *
 * @return array{contratos: int, vinculos_nuevos: int, servicios_distintos: int}
 */
function cliente_servicios_sincronizar_desde_contratos(PDO $pdo, ?int $clienteId = null): array {
    $sql = '
        SELECT DISTINCT c.cliente_id, cs.servicio_id
        FROM contratos_servicios cs
        INNER JOIN contratos c ON c.id = cs.contrato_id
        WHERE c.cliente_id IS NOT NULL
    ';
    $params = [];
    if ($clienteId !== null && $clienteId > 0) {
        $sql .= ' AND c.cliente_id = ?';
        $params[] = $clienteId;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $contratosClientes = [];
    $vinculosNuevos = 0;
    $serviciosDistintos = 0;

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $cid = (int) $row['cliente_id'];
        $sid = (int) $row['servicio_id'];
        if ($cid < 1 || $sid < 1) {
            continue;
        }
        $contratosClientes[$cid] = true;
        $serviciosDistintos++;
        if (cliente_servicios_vincular($pdo, $cid, $sid)) {
            $vinculosNuevos++;
        }
    }

    return [
        'clientes' => count($contratosClientes),
        'vinculos_nuevos' => $vinculosNuevos,
        'servicios_distintos' => $serviciosDistintos,
    ];
}

/**
 * Lista servicios del cliente con id y nombre (para matching).
 *
 * @return array<int, array{id: int, nombre: string}>
 */
function cliente_servicios_listar_para_matching(PDO $pdo, int $clienteId): array {
    if ($clienteId < 1) {
        return [];
    }

    $stmt = $pdo->prepare('
        SELECT s.id, s.nombre
        FROM cliente_servicios cs
        INNER JOIN servicios s ON s.id = cs.servicio_id
        WHERE cs.cliente_id = ? AND s.activo = 1
        ORDER BY s.nombre
    ');
    $stmt->execute([$clienteId]);

    $out = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $out[(int) $row['id']] = [
            'id' => (int) $row['id'],
            'nombre' => (string) $row['nombre'],
        ];
    }

    return $out;
}
