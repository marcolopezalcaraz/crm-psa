-- Índices para las consultas frecuentes de horas y reportes.
-- Migración idempotente; no modifica ni elimina registros existentes.

ALTER TABLE registros
    ADD INDEX IF NOT EXISTS idx_registros_usuario_fecha_horas
        (user_id, fecha_actividad, hora_inicio, hora_fin),
    ADD INDEX IF NOT EXISTS idx_registros_asignacion_fecha_horas
        (contrato_asignacion_id, fecha_actividad, hora_inicio, hora_fin),
    ADD INDEX IF NOT EXISTS idx_registros_contrato_horas
        (contrato_id, hora_inicio, hora_fin),
    ADD INDEX IF NOT EXISTS idx_registros_fecha
        (fecha_actividad);
