-- Cargo profesional base del usuario y jerarquía operativa.
-- No reemplaza el rol RBAC ni el cargo económico asignado por contrato.

ALTER TABLE cargos_profesionales
    ADD COLUMN IF NOT EXISTS nivel_jerarquico SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER descripcion;

UPDATE cargos_profesionales SET nivel_jerarquico = 10 WHERE nombre = 'Junior';
UPDATE cargos_profesionales SET nivel_jerarquico = 20 WHERE nombre = 'Senior';
UPDATE cargos_profesionales SET nivel_jerarquico = 30 WHERE nombre = 'Supervisión';
UPDATE cargos_profesionales SET nivel_jerarquico = 40 WHERE nombre = 'Gerente';
UPDATE cargos_profesionales SET nivel_jerarquico = 50 WHERE nombre = 'Socio Director';

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS cargo_profesional_id INT NULL AFTER departamento_id;

SET @indice_cargo_usuario = (
    SELECT COUNT(*) FROM information_schema.statistics
    WHERE table_schema = DATABASE() AND table_name = 'users' AND index_name = 'idx_users_cargo_profesional'
);
SET @sql_indice_cargo_usuario = IF(
    @indice_cargo_usuario = 0,
    'ALTER TABLE users ADD INDEX idx_users_cargo_profesional (cargo_profesional_id)',
    'SELECT 1'
);
PREPARE stmt_indice_cargo_usuario FROM @sql_indice_cargo_usuario;
EXECUTE stmt_indice_cargo_usuario;
DEALLOCATE PREPARE stmt_indice_cargo_usuario;

SET @fk_cargo_usuario = (
    SELECT COUNT(*) FROM information_schema.table_constraints
    WHERE constraint_schema = DATABASE() AND table_name = 'users'
      AND constraint_name = 'fk_users_cargo_profesional' AND constraint_type = 'FOREIGN KEY'
);
SET @sql_fk_cargo_usuario = IF(
    @fk_cargo_usuario = 0,
    'ALTER TABLE users ADD CONSTRAINT fk_users_cargo_profesional FOREIGN KEY (cargo_profesional_id) REFERENCES cargos_profesionales(id)',
    'SELECT 1'
);
PREPARE stmt_fk_cargo_usuario FROM @sql_fk_cargo_usuario;
EXECUTE stmt_fk_cargo_usuario;
DEALLOCATE PREPARE stmt_fk_cargo_usuario;
