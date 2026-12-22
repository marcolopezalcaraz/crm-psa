-- Planificación de tareas dentro de ejecuciones contractuales.
-- Migración idempotente y compatible con asignaciones históricas.

CREATE TABLE IF NOT EXISTS contratos_tareas_catalogo (
    id INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(180) NOT NULL,
    descripcion TEXT NULL,
    departamento_id INT NULL,
    actividad_id INT NULL,
    horas_estimadas DECIMAL(10,2) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT NOT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_contratos_tareas_catalogo_nombre (nombre),
    KEY idx_contratos_tareas_catalogo_activo (activo, nombre),
    KEY idx_contratos_tareas_catalogo_actividad (actividad_id),
    CONSTRAINT fk_ctc_departamento FOREIGN KEY (departamento_id) REFERENCES departamentos(id),
    CONSTRAINT fk_ctc_actividad FOREIGN KEY (actividad_id) REFERENCES actividades(id),
    CONSTRAINT fk_ctc_created_by FOREIGN KEY (created_by) REFERENCES users(id),
    CONSTRAINT fk_ctc_updated_by FOREIGN KEY (updated_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE contratos_asignaciones
    ADD COLUMN IF NOT EXISTS tipo ENUM('acceso','tarea') NOT NULL DEFAULT 'tarea' AFTER ejecucion_id,
    ADD COLUMN IF NOT EXISTS tarea_catalogo_id INT NULL AFTER actividad_id,
    ADD COLUMN IF NOT EXISTS fecha_inicio DATE NULL AFTER horas_estimadas,
    ADD COLUMN IF NOT EXISTS completada_por INT NULL AFTER cancelacion_horas,
    ADD COLUMN IF NOT EXISTS completada_at DATETIME NULL AFTER completada_por,
    ADD COLUMN IF NOT EXISTS idempotency_key CHAR(64) NULL AFTER asignado_por,
    ADD INDEX IF NOT EXISTS idx_asignaciones_tipo (tipo),
    ADD INDEX IF NOT EXISTS idx_asignaciones_catalogo (tarea_catalogo_id),
    ADD INDEX IF NOT EXISTS idx_asignaciones_fechas (fecha_inicio, fecha_limite);

SET @uq_idempotencia_existe = (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'contratos_asignaciones'
      AND INDEX_NAME = 'uq_contratos_asignaciones_idempotency'
);
SET @sql_uq_idempotencia = IF(@uq_idempotencia_existe = 0,
    'ALTER TABLE contratos_asignaciones ADD UNIQUE KEY uq_contratos_asignaciones_idempotency (idempotency_key)',
    'SET @idempotencia_noop = 1');
PREPARE stmt_uq_idempotencia FROM @sql_uq_idempotencia;
EXECUTE stmt_uq_idempotencia;
DEALLOCATE PREPARE stmt_uq_idempotencia;

SET @fk_catalogo_existe = (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'contratos_asignaciones'
      AND CONSTRAINT_NAME = 'fk_asignaciones_tarea_catalogo'
);
SET @sql_fk_catalogo = IF(@fk_catalogo_existe = 0,
    'ALTER TABLE contratos_asignaciones ADD CONSTRAINT fk_asignaciones_tarea_catalogo FOREIGN KEY (tarea_catalogo_id) REFERENCES contratos_tareas_catalogo(id)',
    'SELECT 1');
PREPARE stmt_fk_catalogo FROM @sql_fk_catalogo;
EXECUTE stmt_fk_catalogo;
DEALLOCATE PREPARE stmt_fk_catalogo;

SET @fk_completada_por_existe = (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'contratos_asignaciones'
      AND CONSTRAINT_NAME = 'fk_asignaciones_completada_por'
);
SET @sql_fk_completada_por = IF(@fk_completada_por_existe = 0,
    'ALTER TABLE contratos_asignaciones ADD CONSTRAINT fk_asignaciones_completada_por FOREIGN KEY (completada_por) REFERENCES users(id)',
    'SELECT 1');
PREPARE stmt_fk_completada_por FROM @sql_fk_completada_por;
EXECUTE stmt_fk_completada_por;
DEALLOCATE PREPARE stmt_fk_completada_por;

CREATE TABLE IF NOT EXISTS contratos_asignacion_responsables (
    asignacion_id INT NOT NULL,
    usuario_id INT NOT NULL,
    es_principal TINYINT(1) NOT NULL DEFAULT 0,
    asignado_por INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (asignacion_id, usuario_id),
    KEY idx_car_usuario (usuario_id, asignacion_id),
    CONSTRAINT fk_car_asignacion FOREIGN KEY (asignacion_id) REFERENCES contratos_asignaciones(id) ON DELETE CASCADE,
    CONSTRAINT fk_car_usuario FOREIGN KEY (usuario_id) REFERENCES users(id),
    CONSTRAINT fk_car_asignado_por FOREIGN KEY (asignado_por) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Solo se marcan como accesos las filas generadas por el flujo técnico actual.
-- Una tarea histórica sin actividad permanece como tarea para evitar falsos positivos.
UPDATE contratos_asignaciones
SET tipo = 'acceso'
WHERE actividad_id IS NULL
  AND descripcion = 'Participante habilitado para registrar actividades en la ejecución.';

INSERT IGNORE INTO contratos_asignacion_responsables
    (asignacion_id, usuario_id, es_principal, asignado_por)
SELECT id, usuario_id, 1, asignado_por
FROM contratos_asignaciones;

-- Una carga vinculada a una tarea contractual se identifica mediante
-- contrato_asignacion_id; no necesita una actividad del catálogo general.
ALTER TABLE registros
    MODIFY COLUMN actividad_id INT NULL;

CREATE TABLE IF NOT EXISTS contratos_asignacion_historial (
    id BIGINT NOT NULL AUTO_INCREMENT,
    asignacion_id INT NOT NULL,
    estado_anterior VARCHAR(30) NOT NULL,
    estado_nuevo VARCHAR(30) NOT NULL,
    fecha_evento DATE NOT NULL,
    departamento_id INT NOT NULL,
    comentario TEXT NULL,
    usuario_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_cah_asignacion (asignacion_id, created_at),
    KEY idx_cah_usuario (usuario_id, created_at),
    CONSTRAINT fk_cah_asignacion FOREIGN KEY (asignacion_id) REFERENCES contratos_asignaciones(id) ON DELETE CASCADE,
    CONSTRAINT fk_cah_usuario FOREIGN KEY (usuario_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contratos_asignacion_alertas_email (
    id BIGINT NOT NULL AUTO_INCREMENT,
    asignacion_id INT NOT NULL,
    usuario_id INT NOT NULL,
    tipo ENUM('proxima','vence_hoy','vencida') NOT NULL,
    fecha_referencia DATE NOT NULL,
    estado ENUM('pendiente','enviada','fallida') NOT NULL DEFAULT 'pendiente',
    intentos SMALLINT NOT NULL DEFAULT 0,
    ultimo_error VARCHAR(500) NULL,
    enviado_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_alerta_asignacion_usuario_tipo_fecha (asignacion_id, usuario_id, tipo, fecha_referencia),
    KEY idx_alertas_estado (estado, created_at),
    CONSTRAINT fk_caae_asignacion FOREIGN KEY (asignacion_id) REFERENCES contratos_asignaciones(id) ON DELETE CASCADE,
    CONSTRAINT fk_caae_usuario FOREIGN KEY (usuario_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
