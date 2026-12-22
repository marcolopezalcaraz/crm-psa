-- Agrega el codigo de area utilizado para numerar contratos.
-- Es idempotente y no modifica los valores existentes del catalogo.

ALTER TABLE categoria
    ADD COLUMN IF NOT EXISTS codigo_area VARCHAR(10) NULL DEFAULT NULL AFTER nombre;

SHOW COLUMNS FROM categoria LIKE 'codigo_area';
