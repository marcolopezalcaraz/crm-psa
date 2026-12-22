ALTER TABLE users
    ADD COLUMN IF NOT EXISTS es_super_admin TINYINT(1) NOT NULL DEFAULT 0
    AFTER rol;

CREATE TABLE IF NOT EXISTS security_audit_logs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    actor_user_id INT(11) DEFAULT NULL,
    event_type VARCHAR(100) NOT NULL,
    target_user_id INT(11) DEFAULT NULL,
    details TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_security_audit_actor (actor_user_id, created_at),
    KEY idx_security_audit_target (target_user_id, created_at),
    KEY idx_security_audit_event (event_type, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
