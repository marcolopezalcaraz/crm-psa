-- Rollback técnico. Ejecutar únicamente junto con la reversión del código.

SET @uq_idempotencia_existe = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'contratos_asignaciones'
      AND INDEX_NAME = 'uq_contratos_asignaciones_idempotency'
);

SET @sql_drop_uq_idempotencia = IF(
    @uq_idempotencia_existe > 0,
    'ALTER TABLE contratos_asignaciones DROP INDEX uq_contratos_asignaciones_idempotency',
    'SET @idempotencia_noop = 1'
);

PREPARE stmt_drop_uq_idempotencia FROM @sql_drop_uq_idempotencia;
EXECUTE stmt_drop_uq_idempotencia;
DEALLOCATE PREPARE stmt_drop_uq_idempotencia;

ALTER TABLE contratos_asignaciones
    DROP COLUMN IF EXISTS idempotency_key;
