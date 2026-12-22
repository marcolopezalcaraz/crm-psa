-- Ejecutar una sola vez en cada base de datos (desarrollo y producción).
ALTER TABLE actividades
    ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1 AFTER departamento_id;
