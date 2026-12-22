ALTER TABLE users
    ADD COLUMN IF NOT EXISTS debe_cambiar_password TINYINT(1) NOT NULL DEFAULT 0
    AFTER password;
