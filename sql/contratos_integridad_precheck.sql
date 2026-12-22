-- Auditoría de solo lectura. No modifica estructura ni datos.
SELECT 'asignaciones_sin_contrato' control, COUNT(*) cantidad
FROM contratos_asignaciones ca LEFT JOIN contratos c ON c.id=ca.contrato_id WHERE c.id IS NULL
UNION ALL
SELECT 'registros_sin_contrato', COUNT(*)
FROM registros r LEFT JOIN contratos c ON c.id=r.contrato_id WHERE r.contrato_id IS NOT NULL AND c.id IS NULL
UNION ALL
SELECT 'registros_sin_asignacion', COUNT(*)
FROM registros r LEFT JOIN contratos_asignaciones ca ON ca.id=r.contrato_asignacion_id WHERE r.contrato_asignacion_id IS NOT NULL AND ca.id IS NULL
UNION ALL
SELECT 'registro_contrato_distinto_asignacion', COUNT(*)
FROM registros r JOIN contratos_asignaciones ca ON ca.id=r.contrato_asignacion_id WHERE r.contrato_id<>ca.contrato_id
UNION ALL
SELECT 'contratos_sin_servicios', COUNT(*)
FROM contratos c LEFT JOIN contratos_servicios cs ON cs.contrato_id=c.id WHERE cs.id IS NULL;
