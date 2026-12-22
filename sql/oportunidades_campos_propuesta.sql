-- Campos de seguimiento comercial (Excel propuestas RBPY)
-- Ejecutar en phpMyAdmin si la migración automática no corrió.

ALTER TABLE oportunidades
  ADD COLUMN IF NOT EXISTS moneda ENUM('PYG','USD') NOT NULL DEFAULT 'PYG' AFTER valor_propuesto,
  ADD COLUMN IF NOT EXISTS tipo_cambio_usd_pyg DECIMAL(12,4) NULL AFTER moneda,
  ADD COLUMN IF NOT EXISTS valor_moneda_origen DECIMAL(18,2) NULL AFTER tipo_cambio_usd_pyg,
  ADD COLUMN IF NOT EXISTS fecha_envio_propuesta DATE NULL AFTER fecha_cierre_estimada,
  ADD COLUMN IF NOT EXISTS fecha_cierre_real DATE NULL AFTER fecha_envio_propuesta,
  ADD COLUMN IF NOT EXISTS motivo_perdida VARCHAR(255) NULL AFTER fecha_cierre_real,
  ADD COLUMN IF NOT EXISTS referencia_excel VARCHAR(64) NULL AFTER motivo_perdida;

-- MySQL < 8.0 no soporta IF NOT EXISTS en ADD COLUMN; usar includes/oportunidades_campos_propuesta_helper.php

CREATE UNIQUE INDEX uq_oportunidades_referencia_excel ON oportunidades (referencia_excel);
