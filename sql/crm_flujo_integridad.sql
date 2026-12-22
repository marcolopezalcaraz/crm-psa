CREATE TABLE IF NOT EXISTS oportunidades_secuencia (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    ultimo_numero INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO oportunidades_secuencia (id, ultimo_numero)
SELECT 1, COALESCE(MAX(numero_propuesta), 0) FROM oportunidades
ON DUPLICATE KEY UPDATE ultimo_numero = GREATEST(ultimo_numero, VALUES(ultimo_numero));

CREATE TABLE IF NOT EXISTS oportunidades_historial (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    oportunidad_id INT NOT NULL,
    etapa_anterior VARCHAR(50) NULL,
    etapa_nueva VARCHAR(50) NOT NULL,
    cambiado_por INT NULL,
    nota VARCHAR(500) NULL,
    creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_historial_oportunidad (oportunidad_id, creado_en),
    CONSTRAINT fk_historial_oportunidad FOREIGN KEY (oportunidad_id) REFERENCES oportunidades(id) ON DELETE CASCADE,
    CONSTRAINT fk_historial_usuario FOREIGN KEY (cambiado_por) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE oportunidades
    ADD COLUMN IF NOT EXISTS estado_seguimiento ENUM('Activa','En pausa','Histórica') NOT NULL DEFAULT 'Activa' AFTER fecha_proximo_contacto;

ALTER TABLE oportunidades_envios_email
    ADD COLUMN IF NOT EXISTS oportunidad_titulo VARCHAR(255) NULL AFTER oportunidad_id,
    ADD COLUMN IF NOT EXISTS numero_propuesta INT UNSIGNED NULL AFTER oportunidad_titulo;

UPDATE oportunidades
SET estado_seguimiento = 'Histórica'
WHERE referencia_excel IS NOT NULL
  AND etapa NOT IN ('Cerrado Ganado','Cerrado Perdido')
  AND fecha_cierre_estimada < CURDATE();

UPDATE oportunidades
SET fecha_cierre_real = DATE(updated_at)
WHERE etapa IN ('Cerrado Ganado','Cerrado Perdido')
  AND fecha_cierre_real IS NULL;

UPDATE clientes_potenciales cp
LEFT JOIN conversiones_prospecto_cliente cv ON cv.prospecto_id = cp.id
SET cp.estado = 'Descartado', cp.etapa_venta = 'Perdida'
WHERE cp.estado = 'Convertido' AND cv.id IS NULL
  AND EXISTS (SELECT 1 FROM oportunidades o WHERE o.cliente_potencial_id=cp.id AND o.etapa='Cerrado Perdido');
