<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';
/**
 * Asignación por contrato: schema, horas presupuestadas vs cargadas.
 */

const CONTRATOS_ASIGNACIONES_ESTADOS = ['pendiente', 'en_progreso', 'completada', 'cancelada'];

const CONTRATOS_VIGENTES_ESTADOS = ['vigente'];

const CONTRATOS_ASIGNACIONES_CANCELACION_HORAS = ['mantener', 'excluir'];

function contratos_asignaciones_ensure_schema(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contratos_asignaciones (
            id INT AUTO_INCREMENT PRIMARY KEY,
            contrato_id INT NOT NULL,
            usuario_id INT NOT NULL,
            departamento_id INT NULL DEFAULT NULL,
            actividad_id INT NULL DEFAULT NULL,
            titulo VARCHAR(255) NOT NULL,
            descripcion TEXT NULL,
            horas_estimadas DECIMAL(10,2) NULL DEFAULT NULL,
            fecha_limite DATE NULL DEFAULT NULL,
            estado ENUM('pendiente','en_progreso','completada','cancelada') NOT NULL DEFAULT 'pendiente',
            asignado_por INT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_contrato (contrato_id),
            INDEX idx_usuario (usuario_id),
            INDEX idx_estado (estado)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $colContrato = $pdo->query("SHOW COLUMNS FROM registros LIKE 'contrato_id'")->fetch();
    if (!$colContrato) {
        $pdo->exec("ALTER TABLE registros ADD COLUMN contrato_id INT NULL DEFAULT NULL");
    }

    $colAsignacion = $pdo->query("SHOW COLUMNS FROM registros LIKE 'contrato_asignacion_id'")->fetch();
    if (!$colAsignacion) {
        $pdo->exec("ALTER TABLE registros ADD COLUMN contrato_asignacion_id INT NULL DEFAULT NULL AFTER contrato_id");
    }

    $colCancelacion = $pdo->query("SHOW COLUMNS FROM contratos_asignaciones LIKE 'cancelacion_horas'")->fetch();
    if (!$colCancelacion) {
        $pdo->exec("
            ALTER TABLE contratos_asignaciones
            ADD COLUMN cancelacion_horas ENUM('mantener','excluir') NULL DEFAULT NULL
            AFTER estado
        ");
    }

    $done = true;
}

/**
 * Permisos RBAC del módulo (tabla permissions + role_permissions).
 */
function contratos_asignaciones_ensure_rbac_permissions(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }

    $rolesTable = $pdo->query("SHOW TABLES LIKE 'roles'")->fetch();
    if (!$rolesTable) {
        return;
    }

    $permisos = [
        'contratos_asignaciones.view' => 'Ver asignaciones por contrato',
        'contratos_asignaciones.create' => 'Crear asignaciones por contrato',
        'contratos_asignaciones.edit' => 'Editar asignaciones por contrato',
        'contratos_asignaciones.delete' => 'Eliminar asignaciones por contrato',
    ];

    $permisoIds = [];
    foreach ($permisos as $name => $description) {
        $stmt = $pdo->prepare('SELECT id FROM permissions WHERE name = ?');
        $stmt->execute([$name]);
        $id = $stmt->fetchColumn();
        if (!$id) {
            $action = explode('.', $name, 2)[1] ?? 'view';
            $pdo->prepare('INSERT INTO permissions (name, module, action, description) VALUES (?, ?, ?, ?)')
                ->execute([$name, 'contratos_asignaciones', $action, $description]);
            $id = $pdo->lastInsertId();
        }
        $permisoIds[$name] = (int) $id;
    }

    $asignacionPorRol = [
        'admin' => array_keys($permisos),
        'agente' => array_keys($permisos),
        'usuario' => ['contratos_asignaciones.view'],
    ];

    foreach ($asignacionPorRol as $rolName => $permNames) {
        $stmt = $pdo->prepare('SELECT id FROM roles WHERE name = ?');
        $stmt->execute([$rolName]);
        $roleId = $stmt->fetchColumn();
        if (!$roleId) {
            continue;
        }
        foreach ($permNames as $permName) {
            if (!isset($permisoIds[$permName])) {
                continue;
            }
            $check = $pdo->prepare('SELECT id FROM role_permissions WHERE role_id = ? AND permission_id = ?');
            $check->execute([$roleId, $permisoIds[$permName]]);
            if (!$check->fetchColumn()) {
                $pdo->prepare('INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)')
                    ->execute([$roleId, $permisoIds[$permName]]);
            }
        }
    }

    $done = true;
}

function contratos_asignaciones_estado_label(string $estado): string
{
    $labels = [
        'pendiente' => 'Pendiente',
        'en_progreso' => 'En progreso',
        'completada' => 'Completada',
        'cancelada' => 'Cancelada',
    ];
    return $labels[$estado] ?? ucfirst(str_replace('_', ' ', $estado));
}

function contratos_asignaciones_estado_badge(string $estado): string
{
    $classes = [
        'pendiente' => 'badge-warning',
        'en_progreso' => 'badge-info',
        'completada' => 'badge-success',
        'cancelada' => 'badge-danger',
    ];
    return $classes[$estado] ?? 'badge-secondary';
}

function contratos_asignaciones_cancelacion_horas_label(?string $valor): string
{
    $labels = [
        'mantener' => 'Horas mantenidas en el contrato',
        'excluir' => 'Horas excluidas del contrato',
    ];
    return $labels[$valor] ?? '';
}

/**
 * Registros que sí suman al presupuesto del contrato (excluye asignaciones canceladas con "excluir").
 */
function contratos_asignaciones_condicion_horas_cuentan_contrato(string $aliasRegistros = 'r'): string
{
    return "(
        {$aliasRegistros}.contrato_asignacion_id IS NULL
        OR NOT EXISTS (
            SELECT 1 FROM contratos_asignaciones ca_h
            WHERE ca_h.id = {$aliasRegistros}.contrato_asignacion_id
              AND ca_h.tipo = 'tarea'
              AND ca_h.estado = 'cancelada'
              AND ca_h.cancelacion_horas = 'excluir'
        )
    )";
}

/**
 * Horas cargadas en un contrato (respeta cancelación con exclusión).
 */
function contratos_asignaciones_horas_cargadas_contrato(PDO $pdo, int $contratoId): float
{
    $cond = contratos_asignaciones_condicion_horas_cuentan_contrato('r');
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60), 0) AS horas
        FROM registros r
        WHERE r.contrato_id = ?
          AND r.hora_inicio IS NOT NULL
          AND r.hora_fin IS NOT NULL
          AND {$cond}
    ");
    $stmt->execute([$contratoId]);
    return round((float) $stmt->fetchColumn(), 2);
}

/**
 * Todas las horas registradas en una asignación (historial del usuario).
 */
function contratos_asignaciones_horas_registradas_asignacion(PDO $pdo, int $asignacionId): float
{
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60), 0) AS horas
        FROM registros r
        WHERE r.contrato_asignacion_id = ?
          AND r.hora_inicio IS NOT NULL
          AND r.hora_fin IS NOT NULL
    ");
    $stmt->execute([$asignacionId]);
    return round((float) $stmt->fetchColumn(), 2);
}

/**
 * Horas de una asignación que cuentan en el contrato.
 */
function contratos_asignaciones_horas_cargadas_asignacion(PDO $pdo, int $asignacionId): float
{
    $asig = $pdo->prepare('SELECT estado, cancelacion_horas, tipo FROM contratos_asignaciones WHERE id = ?');
    $asig->execute([$asignacionId]);
    $row = $asig->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        return 0.0;
    }
    $total = contratos_asignaciones_horas_registradas_asignacion($pdo, $asignacionId);
    if (($row['tipo'] ?? 'tarea') === 'tarea' && $row['estado'] === 'cancelada' && $row['cancelacion_horas'] === 'excluir') {
        return 0.0;
    }
    return $total;
}

function contratos_asignaciones_porcentaje_uso(?float $cargadas, ?float $presupuestadas): ?float
{
    if ($presupuestadas === null || $presupuestadas <= 0) {
        return null;
    }
    return round(($cargadas / $presupuestadas) * 100, 1);
}

function contratos_asignaciones_bar_class(?float $porcentaje): string
{
    if ($porcentaje === null) {
        return 'bg-secondary';
    }
    if ($porcentaje >= 100) {
        return 'bg-danger';
    }
    if ($porcentaje >= 80) {
        return 'bg-warning';
    }
    return 'bg-success';
}

/**
 * Resume el consumo de una tarea frente a las horas estimadas.
 * Las horas reales representan todo el esfuerzo registrado en la tarea.
 */
function contratos_asignaciones_resumen_estimacion_tarea(?float $estimadas, float $reales, string $estado): array
{
    $reales = round(max(0, $reales), 2);
    if ($estimadas === null || $estimadas <= 0) {
        return [
            'tiene_estimacion' => false,
            'estimadas' => null,
            'reales' => $reales,
            'porcentaje' => null,
            'barra' => 0,
            'color' => 'secondary',
            'etiqueta' => 'Sin estimación',
            'detalle' => $reales > 0 ? number_format($reales, 1) . ' h registradas' : 'Todavía sin horas registradas',
        ];
    }

    $estimadas = round($estimadas, 2);
    $diferencia = round($reales - $estimadas, 2);
    $porcentaje = round(($reales / $estimadas) * 100, 1);
    $desvioPorcentual = round((abs($diferencia) / $estimadas) * 100, 1);
    $cerrada = $estado === 'completada';

    if ($estado === 'cancelada') {
        $color = 'secondary';
        $etiqueta = 'Tarea cancelada';
        $detalle = number_format($reales, 1) . ' de ' . number_format($estimadas, 1) . ' h registradas';
    } elseif ($diferencia > 0.01) {
        $color = 'danger';
        $etiqueta = 'Estimación excedida';
        $detalle = '+' . number_format($diferencia, 1) . ' h (' . number_format($desvioPorcentual, 1) . '% más)';
    } elseif ($cerrada && $reales <= 0.01) {
        $color = 'warning';
        $etiqueta = 'Completada sin horas';
        $detalle = 'No hay carga horaria para comparar';
    } elseif ($cerrada && $diferencia < -0.01) {
        $color = 'success';
        $etiqueta = 'Dentro de estimación';
        $detalle = number_format(abs($diferencia), 1) . ' h menos (' . number_format($desvioPorcentual, 1) . '%)';
    } elseif ($cerrada) {
        $color = 'success';
        $etiqueta = 'Según estimación';
        $detalle = 'Sin desvío';
    } elseif (abs($diferencia) <= 0.01) {
        $color = 'warning';
        $etiqueta = 'Límite alcanzado';
        $detalle = '0,0 h disponibles';
    } elseif ($porcentaje >= 80) {
        $color = 'warning';
        $etiqueta = 'Próxima al límite';
        $detalle = number_format(max(0, -$diferencia), 1) . ' h disponibles';
    } elseif ($reales > 0) {
        $color = 'info';
        $etiqueta = 'En curso';
        $detalle = number_format(max(0, -$diferencia), 1) . ' h disponibles';
    } else {
        $color = 'secondary';
        $etiqueta = 'Sin horas registradas';
        $detalle = number_format($estimadas, 1) . ' h disponibles';
    }

    return [
        'tiene_estimacion' => true,
        'estimadas' => $estimadas,
        'reales' => $reales,
        'diferencia' => $diferencia,
        'porcentaje' => $porcentaje,
        'barra' => min(100, max(0, $porcentaje)),
        'color' => $color,
        'etiqueta' => $etiqueta,
        'detalle' => $detalle,
    ];
}

function contratos_asignaciones_contrato_es_vigente(?string $estado): bool
{
    return in_array($estado, CONTRATOS_VIGENTES_ESTADOS, true);
}

function contratos_asignaciones_usuario_ve_todos(PDO $pdo,?int $userId,?string $userName): bool
{
    if ($userId === null) {
        return false;
    }

    static $cache = [];
    $key = spl_object_id($pdo).':'.$userId.':'.(string)$userName;
    if (!array_key_exists($key, $cache)) {
        $cache[$key] = CrmVisibility::canSeeAllUser($pdo,$userId,$userName);
    }

    return $cache[$key];
}

function contratos_asignaciones_puede_gestionar_contrato(PDO $pdo, int $userId, ?string $userName, int $contratoId): bool
{
    if (contratos_asignaciones_usuario_ve_todos($pdo,$userId,$userName)) {
        return true;
    }

    $stmt = $pdo->prepare('SELECT responsable_id FROM contratos WHERE id = ?');
    $stmt->execute([$contratoId]);
    $responsableId = $stmt->fetchColumn();

    return $responsableId !== false && (int) $responsableId === $userId;
}

function contratos_asignaciones_exigir_acceso_contrato(PDO $pdo, int $userId, ?string $userName, int $contratoId): void
{
    if (!contratos_asignaciones_puede_gestionar_contrato($pdo, $userId, $userName, $contratoId)) {
        header('Location: '.ContratoRoutes::asignaciones(['error'=>'No tiene permiso para gestionar este contrato.']));
        exit;
    }
}

function contratos_asignaciones_exigir_acceso_asignacion(PDO $pdo, int $userId, ?string $userName, array $asignacion): void
{
    if (contratos_asignaciones_puede_gestionar_contrato($pdo, $userId, $userName, (int) $asignacion['contrato_id'])) {
        return;
    }
    if ((int)($asignacion['usuario_id'] ?? 0) === $userId) {
        return;
    }
    if ((int)($asignacion['asignado_por'] ?? 0) === $userId
        && !empty($asignacion['ejecucion_id'])
        && class_exists('ContratoTaskPolicy')
        && ContratoTaskPolicy::puedeVerEjecucion($pdo, $userId, $userName, (int)$asignacion['ejecucion_id'])) {
        return;
    }
    $stmt=$pdo->prepare('SELECT 1 FROM contratos_asignacion_responsables WHERE asignacion_id=? AND usuario_id=?');
    $stmt->execute([(int)($asignacion['id']??0),$userId]);
    if ($stmt->fetchColumn()) {
        return;
    }
    header('Location: '.ContratoRoutes::misAsignaciones(['error'=>'No tiene acceso a esta tarea contractual.']));
    exit;
}

/**
 * Contratos vigentes con resumen de horas para selects y dashboards.
 */
function contratos_asignaciones_listar_contratos_vigentes(PDO $pdo, ?int $userId = null, ?string $userName = null, bool $soloConAsignacion = false): array
{
    $placeholders = implode(',', array_fill(0, count(CONTRATOS_VIGENTES_ESTADOS), '?'));
    $params = CONTRATOS_VIGENTES_ESTADOS;
    $filtroResponsable = '';
    $filtroAsignacion = $soloConAsignacion
        ? ' AND EXISTS (SELECT 1 FROM contratos_asignaciones ca WHERE ca.contrato_id = c.id)'
        : '';

    if ($userId !== null && !contratos_asignaciones_usuario_ve_todos($pdo,$userId,$userName)) {
        $filtroResponsable = ' AND c.responsable_id = ?';
        $params[] = $userId;
    }

    $condicionHoras = contratos_asignaciones_condicion_horas_cuentan_contrato('r');
    $stmt = $pdo->prepare("
        SELECT c.id, c.numero_contrato, c.cliente_id, c.horas_estimadas, c.estado, c.responsable_id,
               cli.nombre AS cliente_nombre,
               COALESCE(rh.horas_cargadas, 0) AS horas_cargadas
        FROM contratos c
        JOIN clientes cli ON c.cliente_id = cli.id
        LEFT JOIN (
            SELECT r.contrato_id,
                   SUM(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60) AS horas_cargadas
            FROM registros r
            WHERE r.contrato_id IS NOT NULL
              AND r.hora_inicio IS NOT NULL
              AND r.hora_fin IS NOT NULL
              AND {$condicionHoras}
            GROUP BY r.contrato_id
        ) rh ON rh.contrato_id = c.id
        WHERE c.estado IN ($placeholders)$filtroResponsable$filtroAsignacion
        ORDER BY cli.nombre ASC, c.numero_contrato ASC
    ");
    $stmt->execute($params);
    $contratos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($contratos as &$contrato) {
        $cargadas = round((float) ($contrato['horas_cargadas'] ?? 0), 2);
        $presupuestadas = (float) ($contrato['horas_estimadas'] ?? 0);
        $contrato['horas_cargadas'] = $cargadas;
        $contrato['horas_restantes'] = $presupuestadas > 0 ? round($presupuestadas - $cargadas, 2) : null;
        $contrato['porcentaje_uso'] = contratos_asignaciones_porcentaje_uso($cargadas, $presupuestadas);
    }
    unset($contrato);

    return $contratos;
}

function contratos_asignaciones_listar_asignaciones(PDO $pdo, ?int $userId = null, ?string $userName = null, int $limit = 200): array
{
    $params = [];
    $filtroResponsable = '';

    if ($userId !== null && !contratos_asignaciones_usuario_ve_todos($pdo,$userId,$userName)) {
        $filtroResponsable = ' AND c.responsable_id = ?';
        $params[] = $userId;
    }

    $limit = max(1, min(500, $limit));
    $stmt = $pdo->prepare("
        SELECT ca.*,
               c.numero_contrato, c.horas_estimadas AS contrato_horas_estimadas,
               cli.nombre AS cliente_nombre,
               u.name AS usuario_nombre,
               (SELECT GROUP_CONCAT(u2.name ORDER BY ar2.es_principal DESC,u2.name SEPARATOR ', ')
                FROM contratos_asignacion_responsables ar2 JOIN users u2 ON u2.id=ar2.usuario_id
                WHERE ar2.asignacion_id=ca.id) AS responsables_nombres,
               ap.name AS asignado_por_nombre,
               tc.nombre AS tarea_catalogo_nombre,
               e.titulo AS ejecucion_titulo,
               e.estado AS ejecucion_estado,
               e.periodo_desde AS ejecucion_desde,
               e.periodo_hasta AS ejecucion_hasta,
               CASE
                   WHEN ca.estado='cancelada' AND ca.cancelacion_horas='excluir' THEN 0
                   ELSE COALESCE(rh.horas_cargadas, 0)
               END AS horas_cargadas
        FROM contratos_asignaciones ca
        JOIN contratos c ON ca.contrato_id = c.id
        JOIN clientes cli ON c.cliente_id = cli.id
        JOIN users u ON ca.usuario_id = u.id
        JOIN users ap ON ca.asignado_por = ap.id
        LEFT JOIN contratos_tareas_catalogo tc ON ca.tarea_catalogo_id = tc.id
        LEFT JOIN contratos_ejecuciones e ON e.id = ca.ejecucion_id
        LEFT JOIN (
            SELECT r.contrato_asignacion_id,
                   SUM(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60) AS horas_cargadas
            FROM registros r
            WHERE r.contrato_asignacion_id IS NOT NULL
              AND r.hora_inicio IS NOT NULL
              AND r.hora_fin IS NOT NULL
            GROUP BY r.contrato_asignacion_id
        ) rh ON rh.contrato_asignacion_id = ca.id
        WHERE ca.tipo='tarea'$filtroResponsable
        ORDER BY ca.created_at DESC
        LIMIT $limit
    ");
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function contratos_asignaciones_contar_activas(PDO $pdo, ?int $userId = null, ?string $userName = null): int
{
    $params = [];
    $filtroResponsable = '';

    if ($userId !== null && !contratos_asignaciones_usuario_ve_todos($pdo,$userId,$userName)) {
        $filtroResponsable = ' AND c.responsable_id = ?';
        $params[] = $userId;
    }

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM contratos_asignaciones ca
        JOIN contratos c ON ca.contrato_id = c.id
        WHERE ca.tipo='tarea' AND ca.estado IN ('pendiente', 'en_progreso')$filtroResponsable
    ");
    $stmt->execute($params);

    return (int) $stmt->fetchColumn();
}

/**
 * Título sugerido: {N° contrato} | {Actividad} | {Usuario asignado}
 */
function contratos_asignaciones_generar_titulo(
    ?string $numeroContrato,
    ?string $actividadNombre,
    ?string $usuarioNombre
): string {
    $partes = array_filter([
        trim((string) $numeroContrato) ?: null,
        trim((string) $actividadNombre) ?: 'Tarea general',
        trim((string) $usuarioNombre) ?: null,
    ], static fn($p) => $p !== null && $p !== '');

    return implode(' | ', $partes);
}

/**
 * IDs del responsable y del equipo asignado del contrato.
 * @return int[]
 */
function contratos_asignaciones_ids_usuarios_contrato(PDO $pdo, int $contratoId): array
{
    $stmt = $pdo->prepare('SELECT responsable_id, equipo_asignado FROM contratos WHERE id = ?');
    $stmt->execute([$contratoId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        return [];
    }

    $ids = [];
    if (!empty($row['responsable_id'])) {
        $ids[] = (int) $row['responsable_id'];
    }
    if (!empty($row['equipo_asignado'])) {
        $equipo = json_decode($row['equipo_asignado'], true);
        if (is_array($equipo)) {
            foreach ($equipo as $uid) {
                $ids[] = (int) $uid;
            }
        }
    }

    return array_values(array_unique(array_filter($ids, static fn($id) => $id > 0)));
}

function contratos_asignaciones_usuarios_permitidos_contrato(PDO $pdo, int $contratoId): array
{
    $ids = contratos_asignaciones_ids_usuarios_contrato($pdo, $contratoId);
    if (empty($ids)) {
        return [];
    }

    $stmt = $pdo->prepare('SELECT responsable_id FROM contratos WHERE id = ?');
    $stmt->execute([$contratoId]);
    $responsableId = (int) ($stmt->fetchColumn() ?: 0);

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("
        SELECT id, name, email, departamento_id
        FROM users
        WHERE activo = 1 AND id IN ($placeholders)
        ORDER BY name ASC
    ");
    $stmt->execute($ids);
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($usuarios as &$u) {
        $u['es_responsable'] = ((int) $u['id'] === $responsableId);
    }
    unset($u);

    return $usuarios;
}

function contratos_asignaciones_usuario_permitido_en_contrato(PDO $pdo, int $contratoId, int $usuarioId): bool
{
    return in_array($usuarioId, contratos_asignaciones_ids_usuarios_contrato($pdo, $contratoId), true);
}

function contratos_asignaciones_obtener(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("
        SELECT ca.*,
               c.numero_contrato, c.cliente_id, c.responsable_id AS contrato_responsable_id,
               c.horas_estimadas AS contrato_horas_estimadas, c.estado AS contrato_estado,
               cli.nombre AS cliente_nombre,
               u.name AS usuario_nombre,
               ap.name AS asignado_por_nombre,
               tc.nombre AS tarea_catalogo_nombre,
               e.titulo AS ejecucion_titulo,
               e.estado AS ejecucion_estado,
               e.periodo_desde AS ejecucion_desde,
               e.periodo_hasta AS ejecucion_hasta
        FROM contratos_asignaciones ca
        JOIN contratos c ON ca.contrato_id = c.id
        JOIN clientes cli ON c.cliente_id = cli.id
        JOIN users u ON ca.usuario_id = u.id
        JOIN users ap ON ca.asignado_por = ap.id
        LEFT JOIN contratos_tareas_catalogo tc ON ca.tarea_catalogo_id = tc.id
        LEFT JOIN contratos_ejecuciones e ON e.id = ca.ejecucion_id
        WHERE ca.id = ?
    ");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}
