<?php
/**
 * Gestión de Proyectos (PM) — módulo independiente del CRM.
 * Proyectos y tareas sin vínculo a contratos, clientes u oportunidades.
 */

const PM_PROYECTO_ESTADOS = ['activo', 'archivado'];
const PM_TAREA_ESTADOS = ['pendiente', 'en_progreso', 'completada', 'cancelada'];
const PM_TAREA_PRIORIDADES = ['baja', 'media', 'alta'];
const PM_MIEMBRO_ROLES = ['owner', 'miembro'];

function pm_ensure_schema(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pm_proyectos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(255) NOT NULL,
            descripcion TEXT NULL,
            responsable_id INT NOT NULL,
            estado ENUM('activo','archivado') NOT NULL DEFAULT 'activo',
            fecha_inicio DATE NULL DEFAULT NULL,
            fecha_fin DATE NULL DEFAULT NULL,
            created_by INT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_responsable (responsable_id),
            INDEX idx_estado (estado)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pm_proyecto_miembros (
            id INT AUTO_INCREMENT PRIMARY KEY,
            proyecto_id INT NOT NULL,
            user_id INT NOT NULL,
            rol ENUM('owner','miembro') NOT NULL DEFAULT 'miembro',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_proyecto_user (proyecto_id, user_id),
            INDEX idx_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pm_tareas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            proyecto_id INT NOT NULL,
            titulo VARCHAR(255) NOT NULL,
            descripcion TEXT NULL,
            asignado_id INT NULL DEFAULT NULL,
            estado ENUM('pendiente','en_progreso','completada','cancelada') NOT NULL DEFAULT 'pendiente',
            prioridad ENUM('baja','media','alta') NOT NULL DEFAULT 'media',
            fecha_limite DATE NULL DEFAULT NULL,
            orden INT NOT NULL DEFAULT 0,
            created_by INT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_proyecto (proyecto_id),
            INDEX idx_asignado (asignado_id),
            INDEX idx_estado (estado)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $done = true;
}

function pm_ensure_rbac_permissions(PDO $pdo): void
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
        'pm.view' => 'Ver módulo de gestión de proyectos',
        'pm.proyectos.create' => 'Crear proyectos PM',
        'pm.proyectos.edit' => 'Editar proyectos PM',
        'pm.proyectos.delete' => 'Eliminar o archivar proyectos PM',
        'pm.tareas.manage' => 'Gestionar tareas en proyectos PM (crear/editar/eliminar)',
    ];

    $permisoIds = [];
    foreach ($permisos as $name => $description) {
        $stmt = $pdo->prepare('SELECT id FROM permissions WHERE name = ?');
        $stmt->execute([$name]);
        $id = $stmt->fetchColumn();
        if (!$id) {
            $action = explode('.', $name, 2)[1] ?? 'view';
            $module = strpos($name, 'proyectos') !== false ? 'pm_proyectos' : (strpos($name, 'tareas') !== false ? 'pm_tareas' : 'pm');
            $pdo->prepare('INSERT INTO permissions (name, module, action, description) VALUES (?, ?, ?, ?)')
                ->execute([$name, $module, $action, $description]);
            $id = $pdo->lastInsertId();
        }
        $permisoIds[$name] = (int) $id;
    }

    $asignacionPorRol = [
        'admin' => array_keys($permisos),
        'agente' => array_keys($permisos),
        'usuario' => ['pm.view', 'pm.tareas.manage'],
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

function pm_es_admin_rol(string $rol): bool
{
    return $rol === 'admin';
}

function pm_usuario_es_miembro_proyecto(PDO $pdo, int $proyectoId, int $userId): bool
{
    $stmt = $pdo->prepare('SELECT 1 FROM pm_proyecto_miembros WHERE proyecto_id = ? AND user_id = ? LIMIT 1');
    $stmt->execute([$proyectoId, $userId]);
    return (bool) $stmt->fetchColumn();
}

function pm_puede_ver_proyecto(PDO $pdo, int $userId, string $rol, int $proyectoId): bool
{
    if (pm_es_admin_rol($rol)) {
        return true;
    }
    $stmt = $pdo->prepare('
        SELECT 1 FROM pm_proyectos p
        WHERE p.id = ?
        AND (
            p.responsable_id = ?
            OR p.created_by = ?
            OR EXISTS (SELECT 1 FROM pm_proyecto_miembros m WHERE m.proyecto_id = p.id AND m.user_id = ?)
        )
        LIMIT 1
    ');
    $stmt->execute([$proyectoId, $userId, $userId, $userId]);
    return (bool) $stmt->fetchColumn();
}

function pm_puede_editar_proyecto(PDO $pdo, int $userId, string $rol, int $proyectoId): bool
{
    if (pm_es_admin_rol($rol)) {
        return true;
    }
    $stmt = $pdo->prepare('
        SELECT 1 FROM pm_proyectos p
        LEFT JOIN pm_proyecto_miembros m ON m.proyecto_id = p.id AND m.user_id = ? AND m.rol = \'owner\'
        WHERE p.id = ? AND (p.responsable_id = ? OR m.id IS NOT NULL)
        LIMIT 1
    ');
    $stmt->execute([$userId, $proyectoId, $userId]);
    return (bool) $stmt->fetchColumn();
}

function pm_puede_gestionar_tarea(PDO $pdo, int $userId, string $rol, int $proyectoId, ?int $tareaAsignadoId = null, bool $tienePermisoManage = false): bool
{
    if (!pm_puede_ver_proyecto($pdo, $userId, $rol, $proyectoId)) {
        return false;
    }
    if (pm_es_admin_rol($rol) || $tienePermisoManage) {
        return true;
    }
    if (pm_puede_editar_proyecto($pdo, $userId, $rol, $proyectoId)) {
        return true;
    }
    if ($tareaAsignadoId !== null && (int) $tareaAsignadoId === $userId) {
        return true;
    }
    return pm_usuario_es_miembro_proyecto($pdo, $proyectoId, $userId);
}

function pm_sync_miembros_proyecto(PDO $pdo, int $proyectoId, int $responsableId, array $miembroIds): void
{
    $pdo->prepare('DELETE FROM pm_proyecto_miembros WHERE proyecto_id = ?')->execute([$proyectoId]);

    $insert = $pdo->prepare('INSERT INTO pm_proyecto_miembros (proyecto_id, user_id, rol) VALUES (?, ?, ?)');
    $insert->execute([$proyectoId, $responsableId, 'owner']);

    $miembroIds = array_unique(array_map('intval', $miembroIds));
    foreach ($miembroIds as $uid) {
        if ($uid <= 0 || $uid === $responsableId) {
            continue;
        }
        $insert->execute([$proyectoId, $uid, 'miembro']);
    }
}

function pm_usuarios_activos(PDO $pdo): array
{
    return $pdo->query("SELECT id, name, email FROM users WHERE activo = 1 ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
}

function pm_usuario_activo(PDO $pdo, int $userId): bool
{
    if ($userId <= 0) {
        return false;
    }
    $stmt = $pdo->prepare('SELECT 1 FROM users WHERE id = ? AND activo = 1 LIMIT 1');
    $stmt->execute([$userId]);
    return (bool) $stmt->fetchColumn();
}

function pm_usuario_asignable_proyecto(PDO $pdo, int $proyectoId, ?int $userId): bool
{
    return $userId === null || pm_usuario_es_miembro_proyecto($pdo, $proyectoId, $userId);
}

function pm_validar_periodo(?string $fechaInicio, ?string $fechaFin): ?string
{
    foreach ([$fechaInicio, $fechaFin] as $fecha) {
        if ($fecha !== null) {
            $partes = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $fecha, $matches)
                ? array_map('intval', array_slice($matches, 1))
                : [];
            if (count($partes) !== 3 || !checkdate($partes[1], $partes[2], $partes[0])) {
                return 'Ingrese fechas válidas.';
            }
        }
    }
    if ($fechaInicio !== null && $fechaFin !== null && $fechaFin < $fechaInicio) {
        return 'La fecha de fin no puede ser anterior a la fecha de inicio.';
    }
    return null;
}

function pm_listar_proyectos(PDO $pdo, int $userId, string $rol, bool $soloActivos = true): array
{
    $where = $soloActivos ? "p.estado = 'activo'" : '1=1';
    $params = [];

    if (!pm_es_admin_rol($rol)) {
        $where .= ' AND (p.responsable_id = ? OR p.created_by = ? OR EXISTS (
            SELECT 1 FROM pm_proyecto_miembros m WHERE m.proyecto_id = p.id AND m.user_id = ?
        ))';
        $params = [$userId, $userId, $userId];
    }

    $sql = "
        SELECT p.*,
               u.name AS responsable_nombre,
               (SELECT COUNT(*) FROM pm_tareas t WHERE t.proyecto_id = p.id AND t.estado IN ('pendiente','en_progreso')) AS tareas_abiertas,
               (SELECT COUNT(*) FROM pm_proyecto_miembros m WHERE m.proyecto_id = p.id) AS total_miembros
        FROM pm_proyectos p
        JOIN users u ON u.id = p.responsable_id
        WHERE {$where}
        ORDER BY p.updated_at DESC, p.nombre ASC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function pm_obtener_proyecto(PDO $pdo, int $proyectoId): ?array
{
    $stmt = $pdo->prepare("
        SELECT p.*, u.name AS responsable_nombre, c.name AS creador_nombre
        FROM pm_proyectos p
        JOIN users u ON u.id = p.responsable_id
        JOIN users c ON c.id = p.created_by
        WHERE p.id = ?
    ");
    $stmt->execute([$proyectoId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function pm_listar_miembros(PDO $pdo, int $proyectoId): array
{
    $stmt = $pdo->prepare("
        SELECT m.*, u.name, u.email
        FROM pm_proyecto_miembros m
        JOIN users u ON u.id = m.user_id
        WHERE m.proyecto_id = ?
        ORDER BY m.rol DESC, u.name ASC
    ");
    $stmt->execute([$proyectoId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function pm_listar_tareas_proyecto(PDO $pdo, int $proyectoId, ?string $estado = null): array
{
    $sql = "
        SELECT t.*, u.name AS asignado_nombre
        FROM pm_tareas t
        LEFT JOIN users u ON u.id = t.asignado_id
        WHERE t.proyecto_id = ?
    ";
    $params = [$proyectoId];
    if ($estado !== null && in_array($estado, PM_TAREA_ESTADOS, true)) {
        $sql .= ' AND t.estado = ?';
        $params[] = $estado;
    }
    $sql .= ' ORDER BY FIELD(t.estado, \'pendiente\', \'en_progreso\', \'completada\', \'cancelada\'), t.orden ASC, t.fecha_limite ASC, t.id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function pm_listar_mis_tareas(PDO $pdo, int $userId, string $rol): array
{
    $sql = "
        SELECT t.*, p.nombre AS proyecto_nombre, p.estado AS proyecto_estado,
               u.name AS asignado_nombre
        FROM pm_tareas t
        JOIN pm_proyectos p ON p.id = t.proyecto_id
        LEFT JOIN users u ON u.id = t.asignado_id
        WHERE t.estado IN ('pendiente', 'en_progreso')
        AND p.estado = 'activo'
    ";
    $params = [];

    if (!pm_es_admin_rol($rol)) {
        $sql .= ' AND (
            t.asignado_id = ?
            OR p.responsable_id = ?
            OR EXISTS (SELECT 1 FROM pm_proyecto_miembros m WHERE m.proyecto_id = p.id AND m.user_id = ?)
        )';
        $params = [$userId, $userId, $userId];
    }

    $sql .= ' ORDER BY t.fecha_limite IS NULL, t.fecha_limite ASC, FIELD(t.prioridad, \'alta\', \'media\', \'baja\'), t.id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function pm_obtener_tarea(PDO $pdo, int $tareaId): ?array
{
    $stmt = $pdo->prepare("
        SELECT t.*, p.nombre AS proyecto_nombre, u.name AS asignado_nombre
        FROM pm_tareas t
        JOIN pm_proyectos p ON p.id = t.proyecto_id
        LEFT JOIN users u ON u.id = t.asignado_id
        WHERE t.id = ?
    ");
    $stmt->execute([$tareaId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function pm_siguiente_orden_tarea(PDO $pdo, int $proyectoId, string $estado): int
{
    $stmt = $pdo->prepare('SELECT COALESCE(MAX(orden), 0) + 1 FROM pm_tareas WHERE proyecto_id = ? AND estado = ?');
    $stmt->execute([$proyectoId, $estado]);
    return (int) $stmt->fetchColumn();
}

function pm_estado_label(string $estado): string
{
    $labels = [
        'pendiente' => 'Pendiente',
        'en_progreso' => 'En progreso',
        'completada' => 'Completada',
        'cancelada' => 'Cancelada',
        'activo' => 'Activo',
        'archivado' => 'Archivado',
    ];
    return $labels[$estado] ?? $estado;
}

function pm_prioridad_badge_class(string $prioridad): string
{
    return match ($prioridad) {
        'alta' => 'danger',
        'baja' => 'secondary',
        default => 'warning',
    };
}

function pm_estado_tarea_badge_class(string $estado): string
{
    return match ($estado) {
        'en_progreso' => 'primary',
        'completada' => 'success',
        'cancelada' => 'dark',
        default => 'secondary',
    };
}

function pm_paginas_activas(): array
{
    return [
        'proyectos',
        'proyectos/nuevo',
        'proyectos/editar',
        'proyectos/ver',
        'proyectos/archivar',
        'proyectos/tablero',
        'proyectos/mis-tareas',
        'proyectos/tareas/editar',
        'proyectos/tareas/eliminar',
    ];
}

function pm_sidebar_activo(string $currentPage): bool
{
    return in_array($currentPage, pm_paginas_activas(), true);
}
