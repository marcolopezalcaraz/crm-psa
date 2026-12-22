CREATE TABLE IF NOT EXISTS contratos_ejecuciones (
    id INT NOT NULL AUTO_INCREMENT,
    contrato_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NULL,
    periodo_desde DATE NULL,
    periodo_hasta DATE NULL,
    estado ENUM('borrador','planificada','en_progreso','pausada','completada','cancelada') NOT NULL DEFAULT 'planificada',
    created_by INT NOT NULL,
    closed_by INT NULL,
    closed_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_ejecuciones_contrato (contrato_id),
    CONSTRAINT fk_ejecuciones_contrato FOREIGN KEY (contrato_id) REFERENCES contratos(id),
    CONSTRAINT fk_ejecuciones_created_by FOREIGN KEY (created_by) REFERENCES users(id),
    CONSTRAINT fk_ejecuciones_closed_by FOREIGN KEY (closed_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE contratos_asignaciones
    ADD COLUMN IF NOT EXISTS ejecucion_id INT NULL AFTER contrato_id,
    ADD INDEX IF NOT EXISTS idx_asignaciones_ejecucion (ejecucion_id);

SET @fk_existe = (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'contratos_asignaciones'
      AND CONSTRAINT_NAME = 'fk_asignaciones_ejecucion'
);
SET @sql_fk = IF(@fk_existe = 0,
    'ALTER TABLE contratos_asignaciones ADD CONSTRAINT fk_asignaciones_ejecucion FOREIGN KEY (ejecucion_id) REFERENCES contratos_ejecuciones(id)',
    'SELECT 1');
PREPARE stmt_fk FROM @sql_fk;
EXECUTE stmt_fk;
DEALLOCATE PREPARE stmt_fk;

UPDATE contratos_ejecuciones e
JOIN contratos c ON c.id=e.contrato_id
JOIN clientes cli ON cli.id=c.cliente_id
SET e.titulo=LEFT(CONCAT(c.numero_contrato,' — ',cli.nombre),255);
