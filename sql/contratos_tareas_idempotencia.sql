-- Impide que un doble envío del formulario cree la misma tarea más de una vez.
-- Las filas históricas quedan en NULL y no se consideran duplicadas por MariaDB.

ALTER TABLE contratos_asignaciones
    ADD COLUMN IF NOT EXISTS idempotency_key CHAR(64) NULL AFTER asignado_por;

SET @uq_idempotencia_existe = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'contratos_asignaciones'
      AND INDEX_NAME = 'uq_contratos_asignaciones_idempotency'
);

SET @sql_uq_idempotencia = IF(
    @uq_idempotencia_existe = 0,
    'ALTER TABLE contratos_asignaciones ADD UNIQUE KEY uq_contratos_asignaciones_idempotency (idempotency_key)',
    'SET @idempotencia_noop = 1'
);

PREPARE stmt_uq_idempotencia FROM @sql_uq_idempotencia;
EXECUTE stmt_uq_idempotencia;
DEALLOCATE PREPARE stmt_uq_idempotencia;

SHOW COLUMNS FROM contratos_asignaciones LIKE 'idempotency_key';
SHOW INDEX FROM contratos_asignaciones WHERE Key_name = 'uq_contratos_asignaciones_idempotency';
