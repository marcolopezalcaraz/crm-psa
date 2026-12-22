-- Solo lectura. No modifica esquema ni registros.
-- Ejecutar conectado a rbpy antes de decidir migraciones.

SELECT DATABASE() AS base_seleccionada, VERSION() AS version_mysql;

SELECT 'users.debe_cambiar_password' AS verificacion, COUNT(*) AS existe
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'debe_cambiar_password'
UNION ALL
SELECT 'users.es_super_admin', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'es_super_admin'
UNION ALL
SELECT 'security_audit_logs', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'security_audit_logs'
UNION ALL
SELECT 'password_reset_tokens', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'password_reset_tokens'
UNION ALL
SELECT 'clientes_potenciales.fuente_contacto', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'clientes_potenciales' AND COLUMN_NAME = 'fuente_contacto'
UNION ALL
SELECT 'oportunidades.fecha_cierre_real', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'oportunidades' AND COLUMN_NAME = 'fecha_cierre_real'
UNION ALL
SELECT 'oportunidades_envios_email', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'oportunidades_envios_email'
UNION ALL
SELECT 'contratos_ejecuciones', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_ejecuciones'
UNION ALL
SELECT 'contratos_asignaciones.ejecucion_id', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignaciones' AND COLUMN_NAME = 'ejecucion_id'
UNION ALL
SELECT 'actividades.activo', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'actividades' AND COLUMN_NAME = 'activo'
UNION ALL
SELECT 'categoria.codigo_area', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categoria' AND COLUMN_NAME = 'codigo_area'
UNION ALL
SELECT 'cargos_profesionales', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cargos_profesionales'
UNION ALL
SELECT 'cargos_profesionales.nivel_jerarquico', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cargos_profesionales' AND COLUMN_NAME = 'nivel_jerarquico'
UNION ALL
SELECT 'users.cargo_profesional_id', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'cargo_profesional_id'
UNION ALL
SELECT 'cargos_tarifas_hora', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cargos_tarifas_hora'
UNION ALL
SELECT 'usuarios_costos_hora', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuarios_costos_hora'
UNION ALL
SELECT 'contrato_horas_cargo', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contrato_horas_cargo'
UNION ALL
SELECT 'contrato_equipo_cargos', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contrato_equipo_cargos'
UNION ALL
SELECT 'registros.cargo_id', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'registros' AND COLUMN_NAME = 'cargo_id'
UNION ALL
SELECT 'contratos_tareas_catalogo', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_tareas_catalogo'
UNION ALL
SELECT 'contratos_asignaciones.tipo', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignaciones' AND COLUMN_NAME = 'tipo'
UNION ALL
SELECT 'contratos_asignaciones.tarea_catalogo_id', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignaciones' AND COLUMN_NAME = 'tarea_catalogo_id'
UNION ALL
SELECT 'contratos_asignaciones.fecha_inicio', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignaciones' AND COLUMN_NAME = 'fecha_inicio'
UNION ALL
SELECT 'contratos_asignaciones.completada_por', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignaciones' AND COLUMN_NAME = 'completada_por'
UNION ALL
SELECT 'contratos_asignaciones.completada_at', COUNT(*)
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignaciones' AND COLUMN_NAME = 'completada_at'
UNION ALL
SELECT 'contratos_asignacion_responsables', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignacion_responsables'
UNION ALL
SELECT 'contratos_asignacion_historial', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignacion_historial'
UNION ALL
SELECT 'contratos_asignacion_alertas_email', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_asignacion_alertas_email'
UNION ALL
SELECT 'contratos_ejecuciones_pausas', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos_ejecuciones_pausas'
UNION ALL
SELECT 'cotizaciones', COUNT(*)
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cotizaciones';

-- Verificaciones de definición que no se resuelven solamente con existe = 1.
-- registros.actividad_id debe aceptar NULL para cargas de tareas contractuales.
SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND (
      (TABLE_NAME = 'registros' AND COLUMN_NAME = 'actividad_id')
      OR (TABLE_NAME = 'contratos_ejecuciones' AND COLUMN_NAME = 'estado')
      OR (TABLE_NAME = 'contratos_asignaciones' AND COLUMN_NAME = 'tipo')
  )
ORDER BY TABLE_NAME, COLUMN_NAME;

-- Los cinco cargos deben existir y conservar su nivel operativo esperado.
-- La consulta dinámica permite ejecutar el precheck antes de crear la tabla.
SET @cargos_listos = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'cargos_profesionales'
      AND COLUMN_NAME = 'nivel_jerarquico'
);
SET @sql_cargos = IF(
    @cargos_listos = 1,
    'SELECT nombre, nivel_jerarquico, activo FROM cargos_profesionales WHERE nombre IN (''Junior'', ''Senior'', ''Supervisión'', ''Gerente'', ''Socio Director'') ORDER BY nivel_jerarquico, nombre',
    'SELECT ''PENDIENTE: cargos_profesionales/nivel_jerarquico no existe'' AS verificacion'
);
PREPARE stmt_cargos FROM @sql_cargos;
EXECUTE stmt_cargos;
DEALLOCATE PREPARE stmt_cargos;

SELECT TABLE_NAME, INDEX_NAME, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) AS columnas
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = DATABASE()
  AND (
      (TABLE_NAME = 'conversiones_prospecto_cliente' AND INDEX_NAME IN ('uq_conversion_prospecto', 'uq_conversion_oportunidad'))
      OR (TABLE_NAME = 'oportunidades' AND INDEX_NAME = 'uq_oportunidades_referencia_excel')
      OR (TABLE_NAME = 'users' AND INDEX_NAME = 'idx_users_cargo_profesional')
      OR (TABLE_NAME = 'cotizaciones' AND INDEX_NAME = 'uq_cotizaciones_numero')
      OR (TABLE_NAME = 'contratos_tareas_catalogo' AND INDEX_NAME = 'uq_contratos_tareas_catalogo_nombre')
      OR (TABLE_NAME = 'contrato_horas_cargo' AND INDEX_NAME = 'uq_contrato_horas_cargo')
      OR (TABLE_NAME = 'contrato_equipo_cargos' AND INDEX_NAME = 'uq_contrato_equipo_cargo_usuario')
      OR (TABLE_NAME = 'registros' AND INDEX_NAME IN (
          'idx_registros_usuario_fecha_horas',
          'idx_registros_asignacion_fecha_horas',
          'idx_registros_contrato_horas',
          'idx_registros_fecha'
      ))
  )
GROUP BY TABLE_NAME, INDEX_NAME
ORDER BY TABLE_NAME, INDEX_NAME;

-- Deben devolver cero antes de crear los dos índices únicos de conversión.
SELECT 'conversiones.prospecto_id duplicado' AS verificacion, COUNT(*) AS encontrados
FROM (
    SELECT prospecto_id
    FROM conversiones_prospecto_cliente
    WHERE prospecto_id IS NOT NULL
    GROUP BY prospecto_id
    HAVING COUNT(*) > 1
) duplicados_prospecto
UNION ALL
SELECT 'conversiones.oportunidad_id duplicado', COUNT(*)
FROM (
    SELECT oportunidad_id
    FROM conversiones_prospecto_cliente
    WHERE oportunidad_id IS NOT NULL
    GROUP BY oportunidad_id
    HAVING COUNT(*) > 1
) duplicados_oportunidad;

-- Si los campos existen pero faltan índices únicos, ejecutar manualmente los
-- conteos de duplicados incluidos en contratos_integridad_precheck.sql y
-- crm_flujo_integridad.sql antes de aplicar restricciones. No se ejecutan aquí
-- porque este precheck también debe funcionar cuando las columnas aún faltan.

-- Estado esperado para Contactos después de contactos_acceso_roles.sql:
-- agente y usuario deben tener view/create/edit y no delete.
SELECT
    r.name AS rol,
    esperado.name AS permiso,
    CASE WHEN p.id IS NULL THEN 0 ELSE 1 END AS permiso_definido,
    CASE WHEN rp.role_id IS NULL THEN 0 ELSE 1 END AS asignado
FROM roles r
CROSS JOIN (
    SELECT 'contactos.view' AS name
    UNION ALL SELECT 'contactos.create'
    UNION ALL SELECT 'contactos.edit'
    UNION ALL SELECT 'contactos.delete'
) esperado
LEFT JOIN permissions p
    ON p.name = esperado.name
LEFT JOIN role_permissions rp
    ON rp.role_id = r.id
   AND rp.permission_id = p.id
WHERE r.name IN ('agente', 'usuario')
ORDER BY r.name, esperado.name;

-- Ciclo contractual. Antes de contratos_estado_vigente.sql se esperan los
-- estados históricos; después, solo borrador/vigente/finalizado/vencido/cancelado.
SELECT COLUMN_TYPE, COLUMN_DEFAULT, IS_NULLABLE
FROM information_schema.columns
WHERE table_schema = DATABASE()
  AND table_name = 'contratos'
  AND column_name = 'estado';

SELECT LOWER(TRIM(estado)) AS contrato_estado, COUNT(*) AS cantidad
FROM contratos
GROUP BY LOWER(TRIM(estado))
ORDER BY contrato_estado;

SELECT 'contratos_asignaciones.idempotency_key' AS componente, COUNT(*) AS existe
FROM information_schema.columns
WHERE table_schema = DATABASE()
  AND table_name = 'contratos_asignaciones'
  AND column_name = 'idempotency_key';

SELECT 'uq_contratos_asignaciones_idempotency' AS componente, COUNT(*) AS existe
FROM information_schema.statistics
WHERE table_schema = DATABASE()
  AND table_name = 'contratos_asignaciones'
  AND index_name = 'uq_contratos_asignaciones_idempotency';
