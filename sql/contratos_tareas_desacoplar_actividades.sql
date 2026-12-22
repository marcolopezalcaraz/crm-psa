-- Las tareas contractuales planifican trabajo; las actividades clasifican
-- las horas registradas. Son conceptos independientes.
-- Los registros históricos conservan su departamento y actividad propios.

UPDATE contratos_tareas_catalogo
SET departamento_id = NULL,
    actividad_id = NULL,
    horas_estimadas = NULL
WHERE departamento_id IS NOT NULL
   OR actividad_id IS NOT NULL
   OR horas_estimadas IS NOT NULL;

UPDATE contratos_asignaciones
SET departamento_id = NULL,
    actividad_id = NULL
WHERE tipo = 'tarea'
  AND (departamento_id IS NOT NULL OR actividad_id IS NOT NULL);
