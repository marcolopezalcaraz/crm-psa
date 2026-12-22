-- Rollback inmediato de contratos_estado_vigente.sql.
-- IMPORTANTE: finalizado se restaura como renovado. No usar este rollback si ya
-- se crearon contratos finalizados después de publicar el nuevo modelo.

ALTER TABLE contratos
    MODIFY COLUMN estado ENUM(
        'borrador',
        'activo',
        'en progreso',
        'vigente',
        'finalizado',
        'vencido',
        'renovado',
        'cancelado'
    ) NOT NULL DEFAULT 'borrador';

UPDATE contratos SET estado = 'activo' WHERE estado = 'vigente';
UPDATE contratos SET estado = 'renovado' WHERE estado = 'finalizado';

ALTER TABLE contratos
    MODIFY COLUMN estado ENUM(
        'borrador',
        'activo',
        'en progreso',
        'vencido',
        'renovado',
        'cancelado'
    ) NOT NULL DEFAULT 'borrador';

SELECT LOWER(TRIM(estado)) AS estado_restaurado, COUNT(*) AS cantidad
FROM contratos
GROUP BY LOWER(TRIM(estado))
ORDER BY estado_restaurado;
