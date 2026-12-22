<?php

final class ContratoTareaCatalogoRepository
{
    public function __construct(private PDO $pdo) {}

    public function listar(bool $soloActivas = false): array
    {
        $sql = 'SELECT tc.*, u.name creado_por_nombre
                FROM contratos_tareas_catalogo tc
                JOIN users u ON u.id = tc.created_by';
        if ($soloActivas) $sql .= ' WHERE tc.activo = 1';
        $sql .= ' ORDER BY tc.activo DESC, tc.nombre';
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM contratos_tareas_catalogo WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function guardar(array $datos, int $actorId): int
    {
        if (!empty($datos['id'])) {
            $stmt = $this->pdo->prepare('UPDATE contratos_tareas_catalogo SET
                nombre = ?, descripcion = ?, departamento_id = ?, actividad_id = ?,
                horas_estimadas = ?, activo = ?, updated_by = ? WHERE id = ?');
            $stmt->execute([
                $datos['nombre'], $datos['descripcion'], $datos['departamento_id'],
                $datos['actividad_id'], $datos['horas_estimadas'], $datos['activo'],
                $actorId, $datos['id'],
            ]);
            return (int) $datos['id'];
        }
        $stmt = $this->pdo->prepare('INSERT INTO contratos_tareas_catalogo
            (nombre, descripcion, departamento_id, actividad_id, horas_estimadas, activo, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $datos['nombre'], $datos['descripcion'], $datos['departamento_id'],
            $datos['actividad_id'], $datos['horas_estimadas'], $datos['activo'], $actorId,
        ]);
        return (int) $this->pdo->lastInsertId();
    }
}
