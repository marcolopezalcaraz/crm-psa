<?php

final class ContratoTaskPolicy
{
    private const NIVEL_JUNIOR = 10;
    private const NIVEL_SENIOR = 20;

    public static function puedeVerEjecucion(PDO $pdo, int $usuarioId, ?string $usuarioNombre, int $ejecucionId): bool
    {
        $ejecucion = self::ejecucion($pdo, $ejecucionId);
        if (!$ejecucion) {
            return false;
        }
        if (contratos_asignaciones_puede_gestionar_contrato($pdo, $usuarioId, $usuarioNombre, (int) $ejecucion['contrato_id'])) {
            return true;
        }
        return self::esParticipanteActivo($pdo, $ejecucionId, $usuarioId);
    }

    public static function puedeCrearTarea(
        PDO $pdo,
        int $usuarioId,
        ?string $usuarioNombre,
        int $ejecucionId,
        bool $tienePermisoBase
    ): bool {
        $ejecucion = self::ejecucion($pdo, $ejecucionId);
        if (!$ejecucion || ContratoEjecucionConfig::cerrada((string) $ejecucion['estado'])) {
            return false;
        }
        if ($tienePermisoBase
            && contratos_asignaciones_puede_gestionar_contrato($pdo, $usuarioId, $usuarioNombre, (int) $ejecucion['contrato_id'])) {
            return true;
        }
        return self::esDelegadorOperativo($pdo, $usuarioId, $ejecucionId);
    }

    public static function puedeEditarTarea(
        PDO $pdo,
        int $usuarioId,
        ?string $usuarioNombre,
        array $asignacion,
        bool $tienePermisoBase
    ): bool {
        if (($asignacion['tipo'] ?? 'tarea') !== 'tarea'
            || empty($asignacion['ejecucion_id'])
            || ContratoEjecucionConfig::cerrada((string) ($asignacion['ejecucion_estado'] ?? ''))) {
            return false;
        }
        if ($tienePermisoBase
            && contratos_asignaciones_puede_gestionar_contrato($pdo, $usuarioId, $usuarioNombre, (int) $asignacion['contrato_id'])) {
            return true;
        }
        return (int) ($asignacion['asignado_por'] ?? 0) === $usuarioId
            && self::esDelegadorOperativo($pdo, $usuarioId, (int) $asignacion['ejecucion_id']);
    }

    public static function usuariosAsignables(
        PDO $pdo,
        int $usuarioId,
        ?string $usuarioNombre,
        int $ejecucionId,
        bool $tienePermisoBase
    ): array {
        $ejecucion = self::ejecucion($pdo, $ejecucionId);
        if (!$ejecucion) {
            return [];
        }
        $participantes = self::participantes($pdo, $ejecucionId);
        if ($tienePermisoBase
            && contratos_asignaciones_puede_gestionar_contrato($pdo, $usuarioId, $usuarioNombre, (int) $ejecucion['contrato_id'])) {
            return $participantes;
        }
        $actor = self::usuario($pdo, $usuarioId);
        if (!$actor || !self::esDelegadorOperativo($pdo, $usuarioId, $ejecucionId)) {
            return [];
        }
        return array_values(array_filter($participantes, static function (array $participante) use ($actor, $usuarioId): bool {
            return (int) $participante['id'] !== $usuarioId
                && ($participante['rol'] ?? '') === 'usuario'
                && in_array(
                    (int) ($participante['nivel_jerarquico'] ?? 0),
                    [self::NIVEL_JUNIOR, self::NIVEL_SENIOR],
                    true
                )
                && !empty($actor['departamento_id'])
                && (int) $participante['departamento_id'] === (int) $actor['departamento_id'];
        }));
    }

    public static function responsablesPermitidos(
        PDO $pdo,
        int $usuarioId,
        ?string $usuarioNombre,
        int $ejecucionId,
        array $responsables,
        bool $tienePermisoBase
    ): bool {
        $permitidos = array_map(
            static fn(array $usuario): int => (int) $usuario['id'],
            self::usuariosAsignables($pdo, $usuarioId, $usuarioNombre, $ejecucionId, $tienePermisoBase)
        );
        $responsables = array_values(array_unique(array_map('intval', $responsables)));
        return $responsables !== [] && array_diff($responsables, $permitidos) === [];
    }

    public static function esDelegadorOperativo(PDO $pdo, int $usuarioId, int $ejecucionId): bool
    {
        $usuario = self::usuario($pdo, $usuarioId);
        return $usuario !== null
            && ($usuario['rol'] ?? '') === 'usuario'
            && !empty($usuario['departamento_id'])
            && (int) ($usuario['nivel_jerarquico'] ?? 0) >= self::NIVEL_SENIOR
            && self::esParticipanteActivo($pdo, $ejecucionId, $usuarioId);
    }

    private static function ejecucion(PDO $pdo, int $ejecucionId): ?array
    {
        $stmt = $pdo->prepare('SELECT id, contrato_id, estado FROM contratos_ejecuciones WHERE id = ?');
        $stmt->execute([$ejecucionId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private static function usuario(PDO $pdo, int $usuarioId): ?array
    {
        $stmt = $pdo->prepare('SELECT u.id, u.rol, u.departamento_id, u.activo,
                cp.id cargo_id, cp.nombre cargo_nombre, cp.nivel_jerarquico
            FROM users u
            LEFT JOIN cargos_profesionales cp ON cp.id = u.cargo_profesional_id AND cp.activo = 1
            WHERE u.id = ? AND u.activo = 1');
        $stmt->execute([$usuarioId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private static function esParticipanteActivo(PDO $pdo, int $ejecucionId, int $usuarioId): bool
    {
        $stmt = $pdo->prepare("SELECT 1 FROM contratos_asignaciones
            WHERE ejecucion_id = ? AND usuario_id = ? AND tipo = 'acceso'
              AND estado IN ('pendiente','en_progreso') LIMIT 1");
        $stmt->execute([$ejecucionId, $usuarioId]);
        return (bool) $stmt->fetchColumn();
    }

    private static function participantes(PDO $pdo, int $ejecucionId): array
    {
        $stmt = $pdo->prepare("SELECT DISTINCT u.id, u.name, u.email, u.rol, u.departamento_id,
                cp.nombre cargo_nombre, cp.nivel_jerarquico
            FROM contratos_asignaciones ca
            JOIN users u ON u.id = ca.usuario_id AND u.activo = 1
            LEFT JOIN cargos_profesionales cp ON cp.id = u.cargo_profesional_id AND cp.activo = 1
            WHERE ca.ejecucion_id = ? AND ca.tipo = 'acceso'
              AND ca.estado IN ('pendiente','en_progreso')
            ORDER BY u.name");
        $stmt->execute([$ejecucionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
