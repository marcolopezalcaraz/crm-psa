-- Retiro definitivo del módulo heredado de planificaciones/visitas.
-- Ejecutar después de respaldar la base de datos.
SET FOREIGN_KEY_CHECKS = 0;

ALTER TABLE registros DROP COLUMN IF EXISTS planificacion_id;
DROP TABLE IF EXISTS notificaciones_cola;
DROP TABLE IF EXISTS planificaciones_asignaciones;
DROP TABLE IF EXISTS planificaciones_semanales;

SET FOREIGN_KEY_CHECKS = 1;
