-- Cotizador comercial independiente del control económico contractual.

CREATE TABLE IF NOT EXISTS cotizaciones (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(30) NOT NULL,
    cliente VARCHAR(180) NOT NULL,
    responsable VARCHAR(180) NULL,
    area VARCHAR(80) NOT NULL,
    servicio VARCHAR(150) NOT NULL,
    modo VARCHAR(20) NOT NULL,
    lugar VARCHAR(20) NOT NULL DEFAULT 'Capital',
    detalle_json LONGTEXT NOT NULL,
    precio_sugerido_sin_iva DECIMAL(18,2) NOT NULL DEFAULT 0,
    precio_final_sin_iva DECIMAL(18,2) NOT NULL DEFAULT 0,
    iva DECIMAL(18,2) NOT NULL DEFAULT 0,
    precio_final_con_iva DECIMAL(18,2) NOT NULL DEFAULT 0,
    comision DECIMAL(18,2) NOT NULL DEFAULT 0,
    margen_neto DECIMAL(18,2) NOT NULL DEFAULT 0,
    margen_porcentaje DECIMAL(8,2) NOT NULL DEFAULT 0,
    creado_por INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cotizaciones_numero (numero),
    INDEX idx_cotizaciones_fecha (created_at),
    INDEX idx_cotizaciones_cliente (cliente),
    CONSTRAINT fk_cotizaciones_usuario FOREIGN KEY (creado_por) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
