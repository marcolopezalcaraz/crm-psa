-- Ejecutar en producción si el usuario MySQL de la app no tiene permiso CREATE.
-- Tabla de trazabilidad: envíos de documentos de oportunidades por correo.

CREATE TABLE IF NOT EXISTS oportunidades_envios_email (
    id INT AUTO_INCREMENT PRIMARY KEY,
    oportunidad_id INT NOT NULL,
    oportunidad_titulo VARCHAR(255) NULL,
    numero_propuesta INT UNSIGNED NULL,
    documento_id INT NULL,
    enviado_por INT NOT NULL,
    enviado_en DATETIME NOT NULL,
    para_email VARCHAR(255) NOT NULL,
    cc_emails TEXT NULL,
    asunto VARCHAR(500) NOT NULL,
    cuerpo_html MEDIUMTEXT NULL,
    adjunto_nombre VARCHAR(512) NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'enviado',
    mensaje_error VARCHAR(500) NULL,
    KEY idx_oportunidad (oportunidad_id),
    KEY idx_documento (documento_id),
    KEY idx_enviado_en (enviado_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
