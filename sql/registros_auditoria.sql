-- Auditoría básica de altas, ediciones y eliminaciones de horas.
-- No contiene claves foráneas hacia registros para conservar el historial
-- cuando el registro original sea eliminado.

CREATE TABLE IF NOT EXISTS registros_auditoria (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    registro_id BIGINT UNSIGNED NOT NULL,
    actor_user_id INT NULL,
    accion VARCHAR(20) NOT NULL,
    antes_data LONGTEXT NULL,
    despues_data LONGTEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_registros_auditoria_registro (registro_id, created_at),
    KEY idx_registros_auditoria_actor (actor_user_id, created_at),
    KEY idx_registros_auditoria_accion (accion, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
