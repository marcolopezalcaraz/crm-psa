-- Normaliza el ciclo de vida de contratos.
-- Mapeo:
--   activo / en progreso -> vigente
--   renovado             -> finalizado
-- La ejecución conserva su ciclo propio (planificada, en progreso, pausada, etc.).

SELECT LOWER(TRIM(estado)) AS estado_anterior, COUNT(*) AS cantidad
FROM contratos
GROUP BY LOWER(TRIM(estado))
ORDER BY estado_anterior;

-- El ENUM transitorio permite migrar sin convertir valores en cadenas vacías.
ALTER TABLE contratos
    MODIFY COLUMN estado ENUM(
        'borrador',
        'activo',
        'en progreso',
        'vigente',
        'finalizado',
        'vencido',
        'renovado',
        'cancelado'
    ) NOT NULL DEFAULT 'borrador';

UPDATE contratos
SET estado = 'vigente'
WHERE estado IN ('activo', 'en progreso');

UPDATE contratos
SET estado = 'finalizado'
WHERE estado = 'renovado';

-- Retira definitivamente los estados contractuales redundantes.
ALTER TABLE contratos
    MODIFY COLUMN estado ENUM(
        'borrador',
        'vigente',
        'finalizado',
        'vencido',
        'cancelado'
    ) NOT NULL DEFAULT 'borrador';

SELECT LOWER(TRIM(estado)) AS estado_nuevo, COUNT(*) AS cantidad
FROM contratos
GROUP BY LOWER(TRIM(estado))
ORDER BY estado_nuevo;
