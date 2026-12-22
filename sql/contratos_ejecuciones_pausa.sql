ALTER TABLE contratos_ejecuciones
    MODIFY COLUMN estado ENUM('borrador','planificada','en_progreso','pausada','completada','cancelada') NOT NULL DEFAULT 'planificada';

CREATE TABLE IF NOT EXISTS contratos_ejecuciones_pausas (
    id INT NOT NULL AUTO_INCREMENT,
    ejecucion_id INT NOT NULL,
    motivo TEXT NOT NULL,
    pausada_por INT NOT NULL,
    pausada_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reanudada_por INT NULL,
    reanudada_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_ejecucion_pausa_abierta (ejecucion_id, reanudada_at),
    CONSTRAINT fk_ejecucion_pausa_ejecucion FOREIGN KEY (ejecucion_id) REFERENCES contratos_ejecuciones(id),
    CONSTRAINT fk_ejecucion_pausa_usuario FOREIGN KEY (pausada_por) REFERENCES users(id),
    CONSTRAINT fk_ejecucion_reanuda_usuario FOREIGN KEY (reanudada_por) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
