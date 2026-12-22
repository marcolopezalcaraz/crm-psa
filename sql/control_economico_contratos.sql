-- Control económico de contratos.
-- Ejecutar antes de habilitar las pantallas del módulo.

CREATE TABLE IF NOT EXISTS cargos_profesionales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cargos_profesionales_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO cargos_profesionales (nombre, descripcion)
VALUES
    ('Junior', 'Categoría profesional Junior'),
    ('Senior', 'Categoría profesional Senior'),
    ('Supervisión', 'Categoría de supervisión'),
    ('Gerente', 'Categoría de gerencia'),
    ('Socio Director', 'Categoría de socio director')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

CREATE TABLE IF NOT EXISTS cargos_tarifas_hora (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cargo_id INT NOT NULL,
    tarifa_hora DECIMAL(15,2) NOT NULL,
    moneda VARCHAR(3) NOT NULL DEFAULT 'PYG',
    vigente_desde DATE NOT NULL,
    vigente_hasta DATE NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_por INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_cargos_tarifas_cargo FOREIGN KEY (cargo_id) REFERENCES cargos_profesionales(id),
    CONSTRAINT fk_cargos_tarifas_creador FOREIGN KEY (creado_por) REFERENCES users(id),
    INDEX idx_cargos_tarifas_vigencia (cargo_id, vigente_desde, vigente_hasta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios_costos_hora (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    costo_hora DECIMAL(15,2) NOT NULL,
    moneda VARCHAR(3) NOT NULL DEFAULT 'PYG',
    vigente_desde DATE NOT NULL,
    vigente_hasta DATE NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_por INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_costos_usuario FOREIGN KEY (usuario_id) REFERENCES users(id),
    CONSTRAINT fk_usuarios_costos_creador FOREIGN KEY (creado_por) REFERENCES users(id),
    INDEX idx_usuarios_costos_vigencia (usuario_id, vigente_desde, vigente_hasta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contrato_horas_cargo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contrato_id INT NOT NULL,
    cargo_id INT NOT NULL,
    horas_presupuestadas DECIMAL(10,2) NOT NULL DEFAULT 0,
    tarifa_venta_hora DECIMAL(15,2) NULL,
    moneda VARCHAR(3) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_contrato_horas_contrato FOREIGN KEY (contrato_id) REFERENCES contratos(id) ON DELETE CASCADE,
    CONSTRAINT fk_contrato_horas_cargo FOREIGN KEY (cargo_id) REFERENCES cargos_profesionales(id),
    UNIQUE KEY uq_contrato_horas_cargo (contrato_id, cargo_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contrato_equipo_cargos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contrato_id INT NOT NULL,
    usuario_id INT NOT NULL,
    cargo_id INT NOT NULL,
    asignado_por INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_contrato_equipo_cargo_contrato FOREIGN KEY (contrato_id) REFERENCES contratos(id) ON DELETE CASCADE,
    CONSTRAINT fk_contrato_equipo_cargo_usuario FOREIGN KEY (usuario_id) REFERENCES users(id),
    CONSTRAINT fk_contrato_equipo_cargo_cargo FOREIGN KEY (cargo_id) REFERENCES cargos_profesionales(id),
    CONSTRAINT fk_contrato_equipo_cargo_actor FOREIGN KEY (asignado_por) REFERENCES users(id),
    UNIQUE KEY uq_contrato_equipo_cargo_usuario (contrato_id, usuario_id),
    INDEX idx_contrato_equipo_cargo (contrato_id, cargo_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE registros
    ADD COLUMN IF NOT EXISTS cargo_id INT NULL AFTER contrato_asignacion_id;
