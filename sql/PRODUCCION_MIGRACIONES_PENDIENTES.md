# Migraciones pendientes para producción

Fecha de revisión: 24/11/2026.

Antes de ejecutar, realizar un respaldo de la base `rbpy`. Los registros de producción no deben reemplazarse por los datos locales.

## Orden de aplicación para la versión actual

Este es el orden de dependencias, no una autorización para ejecutar todas las
migraciones. Primero se corre `sql/produccion_estado_precheck.sql` y se aplica
únicamente cada bloque que el resultado vigente marque como ausente:

1. Migraciones funcionales anteriores todavía pendientes, respetando sus
   prechecks de integridad.
2. `sql/usuarios_super_admin.sql`.
3. `sql/oportunidades_conversion_unica.sql`, únicamente si los conteos de
   duplicados devuelven cero.
4. `sql/contratos_ejecuciones.sql`.
5. `sql/control_economico_contratos.sql`.
6. `sql/usuarios_cargo_profesional.sql`.
7. `sql/contratos_planificacion_tareas.sql`.
8. `sql/contratos_tareas_desacoplar_actividades.sql`.
9. `sql/contratos_ejecuciones_pausa.sql`.
10. `sql/cotizador.sql`.
11. `sql/contratos_estado_vigente.sql`, únicamente junto con el código que
    reemplaza los estados contractuales anteriores. Seguir obligatoriamente
    `docs/MIGRACION-ESTADOS-CONTRATOS-VIGENTE.md`.
12. `sql/registros_indices_rendimiento.sql`.
13. `sql/contratos_categoria_codigo_area.sql`.
14. `sql/contratos_tareas_idempotencia.sql`, junto con el código que bloquea
    el doble envío de tareas contractuales. Verificar la columna y el índice
    único antes de habilitar nuevamente la aplicación.

Para `release/1.5.2`, el ensayo del 24/11/2026 sobre una copia de producción
detectó pendientes únicamente los pasos 11 a 14. Esta observación no reemplaza
el precheck que debe repetirse con un respaldo fresco durante la ventana.

`sql/contratos_categoria_codigo_area.sql` debe aplicarse antes de habilitar la
creación o edición de contratos. Evita que la aplicación intente agregar
`categoria.codigo_area` durante una petición web.

`sql/registros_indices_rendimiento.sql` no modifica registros: agrega índices
para consultas por usuario, asignación, contrato y fecha. En el ensayo se
conservaron los 32.686 registros y sus identificadores.

`sql/simulador_migracion_pm.sql` queda fuera del despliegue productivo normal:
soporta un simulador local cuya ruta está deshabilitada cuando
`APP_ENV=production`. Solo se aplicará en una copia de trabajo si se autoriza
una migración específica desde el módulo Proyectos.

Antes de la ventana se debe confirmar la versión exacta de MySQL/MariaDB
devuelta por el precheck. Las migraciones usan `ADD COLUMN IF NOT EXISTS` y
`ADD INDEX IF NOT EXISTS`; no deben ejecutarse hasta validar que el motor
productivo admite esa sintaxis.

Después de los pasos 5 y 6, verificar que el precheck devuelva los cinco cargos
con niveles 10, 20, 30, 40 y 50. La migración no asigna cargos a usuarios: esa
carga se realiza desde Usuarios una vez validado el código.

Después del paso 7, comparar antes y después los conteos de
`contratos_asignaciones` y `contratos_asignacion_responsables`. El segundo debe
contener al menos una relación por cada asignación histórica con usuario; no se
deben perder asignaciones ni registros de horas.

## Migración nueva de este bloque

### Cargo profesional y delegación de tareas

`sql/usuarios_cargo_profesional.sql` agrega el cargo profesional base a
`users` y el nivel jerárquico al catálogo existente. Debe ejecutarse antes de
desplegar la delegación de tareas contractuales para Seniors. No asigna cargos
automáticamente: después de aplicarla, un administrador debe completar el
cargo de cada usuario operativo desde el catálogo de usuarios.

El cargo base determina la autorización operativa. El cargo registrado en
`contrato_equipo_cargos` continúa siendo la clasificación económica específica
de cada contrato.

### Cotizador comercial

`sql/cotizador.sql` crea únicamente el histórico de cotizaciones comerciales.
El cotizador mantiene su catálogo y fórmulas separados del control económico
contractual; no modifica contratos, ejecuciones, actividades ni sus costos
reales. Debe ejecutarse antes de habilitar el guardado desde `/cotizador`.

### Control económico de contratos

`sql/control_economico_contratos.sql` crea los cargos profesionales, las tarifas
comerciales históricas, los costos históricos por usuario, el presupuesto de
horas por cargo y el cargo contractual del equipo. También agrega `cargo_id`
nullable a `registros` para conservar el cargo utilizado por las nuevas
actividades.

Debe ejecutarse antes de desplegar las rutas de control económico. No completa
costos ni cargos automáticamente y no altera las actividades existentes.
Después de aplicarla, verificar que existan los cinco cargos iniciales y abrir
`/administracion/control-economico` con la cuenta superadministradora.

### Superadministrador técnico

`sql/usuarios_super_admin.sql` agrega la marca protegida a `users` y crea la
auditoría de seguridad. Debe ejecutarse antes de desplegar el código dependiente.
No designa automáticamente ninguna cuenta. Después del despliegue, la cuenta
autorizada se marca exclusivamente mediante el comando CLI documentado en
`docs/SUPERADMIN.md`.

### Acceso de Contactos

Para habilitar Contactos a los roles agente y usuario con consulta, alta y
edición, pero sin eliminación, ejecutar el archivo
sql/contactos_acceso_roles.sql.

El archivo es idempotente y no modifica contactos ni otros datos funcionales.

Antes de aplicarlo, guardar el estado actual de esos permisos junto al respaldo
de la ventana. Después de aplicarlo, ejecutar
`sql/produccion_estado_precheck.sql`: para `agente` y `usuario`, los permisos
`view`, `create` y `edit` deben indicar `asignado = 1`, mientras que `delete`
debe indicar `asignado = 0`.

## Migración anterior a verificar

Verificar primero:

```sql
SHOW COLUMNS FROM actividades LIKE 'activo';
```

Si la consulta no devuelve ninguna fila, ejecutar:

```sql
ALTER TABLE actividades
    ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1 AFTER departamento_id;
```

Archivo correspondiente: `sql/actividad_estado_activo.sql`.

## Migraciones funcionales anteriores a verificar

Estos archivos deben ejecutarse solamente si el cambio correspondiente todavía no existe en producción:

1. `sql/usuarios_cambio_password_obligatorio.sql`
2. `sql/password_reset_tokens.sql`
3. `sql/clientes_potenciales_fuente_contacto.sql`
4. `sql/oportunidades_campos_propuesta.sql`
5. `sql/oportunidades_envios_email.sql`
6. `sql/oportunidades_conversion_unica.sql`
7. `sql/crm_flujo_integridad.sql`
8. `sql/contratos_integridad_precheck.sql` (solo comprobación previa)
9. `sql/contratos_ejecuciones.sql`
10. `sql/retirar_planificaciones_visitas.sql`

No importar `clientes_potenciales (1).sql` sobre producción: es una copia de datos y podría reemplazar o duplicar información real.

La lista es un inventario de comprobación, no una cola para ejecutar completa.
El estado registrado en agosto puede haber cambiado por despliegues posteriores:
el precheck actual es la única fuente para decidir qué migración falta.

Los archivos de precheck deben revisarse antes de aplicar restricciones. Si informan duplicados o referencias inválidas, corregir esos registros antes de continuar.
