<?php

final class ContratoAsignacionRepository
{
    public function __construct(private PDO $pdo) {}

    public function buscar(int $id, bool $bloquear = false): ?array
    {
        $sql = "SELECT ca.*, c.cliente_id, c.estado contrato_estado, c.numero_contrato,
                       c.responsable_id contrato_responsable_id, u.name usuario_nombre,
                       e.estado ejecucion_estado, e.titulo ejecucion_titulo,
                       e.periodo_desde ejecucion_desde, e.periodo_hasta ejecucion_hasta,
                       tc.nombre tarea_catalogo_nombre
                FROM contratos_asignaciones ca
                JOIN contratos c ON c.id = ca.contrato_id
                JOIN users u ON u.id = ca.usuario_id
                LEFT JOIN contratos_ejecuciones e ON e.id = ca.ejecucion_id
                LEFT JOIN contratos_tareas_catalogo tc ON tc.id = ca.tarea_catalogo_id
                WHERE ca.id = ?" . ($bloquear ? ' FOR UPDATE' : '');
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function contrato(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, cliente_id, estado, numero_contrato FROM contratos WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function ejecucion(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, contrato_id, titulo, estado, periodo_desde, periodo_hasta FROM contratos_ejecuciones WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function catalogo(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM contratos_tareas_catalogo WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function nombreUsuario(int $id): string
    {
        $stmt = $this->pdo->prepare('SELECT name FROM users WHERE id = ? AND activo = 1');
        $stmt->execute([$id]);
        return (string) ($stmt->fetchColumn() ?: '');
    }

    public function nombresUsuarios(array $ids): array
    {
        if (!$ids) return [];
        $stmt = $this->pdo->prepare('SELECT id, name FROM users WHERE activo = 1 AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')');
        $stmt->execute($ids);
        $resultado = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $resultado[(int) $fila['id']] = (string) $fila['name'];
        }
        return $resultado;
    }

    public function crear(array $datos, int $actorId): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO contratos_asignaciones
            (contrato_id, ejecucion_id, tipo, usuario_id, departamento_id, actividad_id,
             tarea_catalogo_id, titulo, descripcion, horas_estimadas, fecha_inicio,
             fecha_limite, estado, asignado_por, idempotency_key)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $datos['contrato_id'], $datos['ejecucion_id'], $datos['tipo'], $datos['usuario_id'],
            $datos['departamento_id'], $datos['actividad_id'], $datos['tarea_catalogo_id'],
            $datos['titulo'], $datos['descripcion'], $datos['horas_estimadas'],
            $datos['fecha_inicio'], $datos['fecha_limite'], $datos['estado'], $actorId,
            $datos['idempotency_key'] ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function idPorIdempotencyKey(string $key): int
    {
        $stmt = $this->pdo->prepare("SELECT id FROM contratos_asignaciones WHERE tipo = 'tarea' AND idempotency_key = ? LIMIT 1");
        $stmt->execute([$key]);
        return (int) ($stmt->fetchColumn() ?: 0);
    }

    public function accesoExistente(int $ejecucionId, int $usuarioId): bool
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM contratos_asignaciones
            WHERE ejecucion_id = ? AND usuario_id = ? AND tipo = 'acceso'
              AND estado IN ('pendiente','en_progreso')");
        $stmt->execute([$ejecucionId, $usuarioId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function actualizar(int $id, array $datos, int $actorId): void
    {
        $completada = $datos['estado'] === 'completada';
        $stmt = $this->pdo->prepare('UPDATE contratos_asignaciones SET
            usuario_id = ?, departamento_id = ?, actividad_id = ?, tarea_catalogo_id = ?,
            titulo = ?, descripcion = ?, horas_estimadas = ?, fecha_inicio = ?, fecha_limite = ?,
            estado = ?, cancelacion_horas = ?, completada_por = ?, completada_at = ?
            WHERE id = ?');
        $stmt->execute([
            $datos['usuario_id'], $datos['departamento_id'], $datos['actividad_id'],
            $datos['tarea_catalogo_id'], $datos['titulo'], $datos['descripcion'],
            $datos['horas_estimadas'], $datos['fecha_inicio'], $datos['fecha_limite'],
            $datos['estado'], $datos['cancelacion_horas'], $completada ? $actorId : null,
            $completada ? date('Y-m-d H:i:s') : null, $id,
        ]);
    }

    public function sincronizarResponsables(int $asignacionId, array $usuarios, int $principal, int $actorId): void
    {
        $actuales = $this->responsablesIds($asignacionId);
        $eliminar = array_values(array_diff($actuales, $usuarios));
        if ($eliminar) {
            $stmt = $this->pdo->prepare('SELECT DISTINCT user_id FROM registros
                WHERE contrato_asignacion_id = ? AND user_id IN (' . implode(',', array_fill(0, count($eliminar), '?')) . ')');
            $stmt->execute(array_merge([$asignacionId], $eliminar));
            if ($stmt->fetchColumn()) {
                throw new InvalidArgumentException('No se puede retirar a un responsable que ya registró horas en la tarea.');
            }
        }
        $this->pdo->prepare('DELETE FROM contratos_asignacion_responsables WHERE asignacion_id = ?')->execute([$asignacionId]);
        $insert = $this->pdo->prepare('INSERT INTO contratos_asignacion_responsables
            (asignacion_id, usuario_id, es_principal, asignado_por) VALUES (?, ?, ?, ?)');
        foreach ($usuarios as $usuarioId) {
            $insert->execute([$asignacionId, $usuarioId, $usuarioId === $principal ? 1 : 0, $actorId]);
        }
    }

    public function responsablesIds(int $asignacionId): array
    {
        $stmt = $this->pdo->prepare('SELECT usuario_id FROM contratos_asignacion_responsables WHERE asignacion_id = ? ORDER BY es_principal DESC, usuario_id');
        $stmt->execute([$asignacionId]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function responsables(int $asignacionId): array
    {
        $stmt = $this->pdo->prepare('SELECT u.id, u.name, u.email, ar.es_principal
            FROM contratos_asignacion_responsables ar
            JOIN users u ON u.id = ar.usuario_id
            WHERE ar.asignacion_id = ? ORDER BY ar.es_principal DESC, u.name');
        $stmt->execute([$asignacionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function usuarioEsResponsable(int $asignacionId, int $usuarioId): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM contratos_asignacion_responsables WHERE asignacion_id = ? AND usuario_id = ?');
        $stmt->execute([$asignacionId, $usuarioId]);
        return (bool) $stmt->fetchColumn();
    }

    public function cantidadRegistros(int $id): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM registros WHERE contrato_asignacion_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM contratos_asignaciones WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() !== 1) throw new RuntimeException('No se pudo eliminar la asignación.');
    }
}
