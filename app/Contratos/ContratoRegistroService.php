<?php

final class ContratoRegistroService
{
    public function __construct(private PDO $pdo, private ContratoAsignacionRepository $repo, private RegistroAuditRepository $audit) {}

    public function registrar(array $post, int $usuarioId, bool $soloHoy = false): array
    {
        $id = (int)($post['contrato_asignacion_id'] ?? 0);
        if ($id < 1) throw new InvalidArgumentException('Asignación inválida.');
        $fecha = (string)($post['fecha_actividad'] ?? '');
        if ($soloHoy && $fecha !== date('Y-m-d')) throw new InvalidArgumentException('Solo puede registrar actividades para el día de hoy.');
        $inicio = trim((string)($post['hora_inicio'] ?? ''));
        $fin = trim((string)($post['hora_fin'] ?? ''));
        $validacion = validarHorasExtrasRegistro($inicio, $fin, $fecha);
        if (!$validacion['valido']) throw new InvalidArgumentException($validacion['mensaje']);

        $this->pdo->beginTransaction();
        try {
            bloquearUsuarioParaRegistro($this->pdo, $usuarioId);
            $asignacion = $this->repo->buscar($id, true);
            if (!$asignacion || (!$this->repo->usuarioEsResponsable($id, $usuarioId) && (int)$asignacion['usuario_id'] !== $usuarioId)) {
                throw new InvalidArgumentException('Asignación no encontrada o no le corresponde.');
            }
            if (in_array($asignacion['estado'], ['cancelada','completada'], true)) throw new InvalidArgumentException('La asignación ya está cerrada y no admite más horas.');
            if ($asignacion['ejecucion_estado'] && !ContratoEjecucionConfig::admiteHoras($asignacion['ejecucion_estado'])) {
                throw new InvalidArgumentException(ContratoEjecucionConfig::pausada($asignacion['ejecucion_estado']) ? 'La ejecución está pausada y no admite nuevas horas.' : 'La ejecución está cerrada y no admite más horas.');
            }
            if (!empty($asignacion['ejecucion_desde']) && $fecha < $asignacion['ejecucion_desde']) throw new InvalidArgumentException('La fecha de la actividad es anterior al inicio de la ejecución seleccionada.');
            if (!empty($asignacion['ejecucion_hasta']) && $fecha > $asignacion['ejecucion_hasta']) throw new InvalidArgumentException('La fecha de la actividad es posterior al cierre de la ejecución seleccionada.');

            validarHorarioDisponibleRegistro($this->pdo, $usuarioId, $fecha, $inicio, $fin);
            $departamentoId = (int)($post['departamento_id'] ?? 0);
            $esTarea = ($asignacion['tipo'] ?? 'acceso') === 'tarea';
            $actividadId = $esTarea ? null : (int)($post['actividad_id'] ?? 0);
            if ($departamentoId < 1 || (!$esTarea && $actividadId < 1) || $fecha === '') {
                throw new InvalidArgumentException($esTarea ? 'Complete fecha y departamento.' : 'Complete fecha, departamento y actividad.');
            }

            $economia = contratos_economia_repository($this->pdo);
            $usaCargo = $economia->schemaDisponible() && $economia->columnaCargoDisponible();
            $cargoId = $usaCargo ? $economia->cargoUsuarioContrato((int)$asignacion['contrato_id'], $usuarioId) : null;
            $columnas = 'fecha_actividad,cliente_id,departamento_id,actividad_id,ejercicio_anio,mes,hora_inicio,hora_fin,comentario_adicional,enlace,user_id,contrato_id,contrato_asignacion_id';
            $valores = [$fecha,$asignacion['cliente_id'],$departamentoId,$actividadId,trim((string)($post['ejercicio_anio']??'')),trim((string)($post['mes']??''))?:null,$inicio,$fin,trim((string)($post['comentario_adicional']??''))?:null,trim((string)($post['enlace']??''))?:null,$usuarioId,$asignacion['contrato_id'],$id];
            if ($usaCargo) {
                $columnas .= ',cargo_id';
                $valores[] = $cargoId;
            }
            $stmt = $this->pdo->prepare('INSERT INTO registros ('.$columnas.') VALUES ('.implode(',', array_fill(0, count($valores), '?')).')');
            $stmt->execute($valores);
            $registroId = (int)$this->pdo->lastInsertId();
            $this->audit->registrar($registroId,$usuarioId,'crear',null,[
                'fecha_actividad'=>$fecha,'cliente_id'=>$asignacion['cliente_id'],'departamento_id'=>$departamentoId,
                'actividad_id'=>$actividadId,'ejercicio_anio'=>$post['ejercicio_anio']??null,'mes'=>$post['mes']??null,
                'hora_inicio'=>$inicio,'hora_fin'=>$fin,'comentario_adicional'=>$post['comentario_adicional']??null,
                'enlace'=>$post['enlace']??null,'user_id'=>$usuarioId,'contrato_id'=>$asignacion['contrato_id'],
                'contrato_asignacion_id'=>$id,
            ]);
            if ($asignacion['estado'] === 'pendiente') $this->pdo->prepare("UPDATE contratos_asignaciones SET estado='en_progreso' WHERE id=?")->execute([$id]);
            $this->pdo->commit();
            return ['asignacion_id'=>$id,'registro_id'=>$registroId];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function actualizarTarea(array $post, int $usuarioId, bool $soloHoy = false): array
    {
        $id = (int)($post['contrato_asignacion_id'] ?? 0);
        $fecha = (string)($post['fecha_actividad'] ?? '');
        $departamentoId = (int)($post['departamento_id'] ?? 0);
        $estadoNuevo = (string)($post['estado_tarea'] ?? '');
        $comentario = trim((string)($post['comentario_adicional'] ?? ''));
        $inicio = trim((string)($post['hora_inicio'] ?? ''));
        $fin = trim((string)($post['hora_fin'] ?? ''));
        if ($id < 1 || $fecha === '' || $departamentoId < 1) throw new InvalidArgumentException('Complete fecha y departamento.');
        if ($inicio === '' || $fin === '') throw new InvalidArgumentException('La hora de inicio y la hora de fin son obligatorias.');
        if ($soloHoy && $fecha !== date('Y-m-d')) throw new InvalidArgumentException('Solo puede actualizar tareas para el día de hoy.');
        if (!in_array($estadoNuevo, ['en_progreso','completada'], true)) throw new InvalidArgumentException('Seleccione un estado válido para la tarea.');
        $validacion = validarHorasExtrasRegistro($inicio, $fin, $fecha);
        if (!$validacion['valido']) throw new InvalidArgumentException($validacion['mensaje']);

        $this->pdo->beginTransaction();
        try {
            bloquearUsuarioParaRegistro($this->pdo, $usuarioId);
            $asignacion = $this->repo->buscar($id, true);
            if (!$asignacion || ($asignacion['tipo'] ?? '') !== 'tarea' || (!$this->repo->usuarioEsResponsable($id, $usuarioId) && (int)$asignacion['usuario_id'] !== $usuarioId)) {
                throw new InvalidArgumentException('Tarea contractual no encontrada o no le corresponde.');
            }
            if (in_array($asignacion['estado'], ['cancelada','completada'], true)) throw new InvalidArgumentException('La tarea ya está cerrada.');
            if ($asignacion['ejecucion_estado'] && !ContratoEjecucionConfig::admiteHoras($asignacion['ejecucion_estado'])) {
                throw new InvalidArgumentException(ContratoEjecucionConfig::pausada($asignacion['ejecucion_estado']) ? 'La ejecución está pausada.' : 'La ejecución está cerrada.');
            }
            if (!empty($asignacion['ejecucion_desde']) && $fecha < $asignacion['ejecucion_desde']) throw new InvalidArgumentException('La fecha de la actividad es anterior al inicio de la ejecución seleccionada.');
            if (!empty($asignacion['ejecucion_hasta']) && $fecha > $asignacion['ejecucion_hasta']) throw new InvalidArgumentException('La fecha de la actividad es posterior al cierre de la ejecución seleccionada.');

            validarHorarioDisponibleRegistro($this->pdo, $usuarioId, $fecha, $inicio, $fin);

            $economia = contratos_economia_repository($this->pdo);
            $usaCargo = $economia->schemaDisponible() && $economia->columnaCargoDisponible();
            $cargoId = $usaCargo ? $economia->cargoUsuarioContrato((int)$asignacion['contrato_id'], $usuarioId) : null;
            $columnas = 'fecha_actividad,cliente_id,departamento_id,actividad_id,ejercicio_anio,mes,hora_inicio,hora_fin,comentario_adicional,enlace,user_id,contrato_id,contrato_asignacion_id';
            $valores = [$fecha,$asignacion['cliente_id'],$departamentoId,null,trim((string)($post['ejercicio_anio']??''))?:date('Y',strtotime($fecha)),trim((string)($post['mes']??''))?:null,$inicio,$fin,$comentario?:null,null,$usuarioId,$asignacion['contrato_id'],$id];
            if ($usaCargo) {
                $columnas .= ',cargo_id';
                $valores[] = $cargoId;
            }
            $stmt = $this->pdo->prepare('INSERT INTO registros ('.$columnas.') VALUES ('.implode(',', array_fill(0, count($valores), '?')).')');
            $stmt->execute($valores);
            $registroId = (int)$this->pdo->lastInsertId();
            $this->audit->registrar($registroId,$usuarioId,'crear',null,[
                'fecha_actividad'=>$fecha,'cliente_id'=>$asignacion['cliente_id'],'departamento_id'=>$departamentoId,
                'actividad_id'=>null,'ejercicio_anio'=>$post['ejercicio_anio']??date('Y',strtotime($fecha)),'mes'=>$post['mes']??null,
                'hora_inicio'=>$inicio,'hora_fin'=>$fin,'comentario_adicional'=>$comentario?:null,
                'enlace'=>null,'user_id'=>$usuarioId,'contrato_id'=>$asignacion['contrato_id'],
                'contrato_asignacion_id'=>$id,
            ]);

            $completada = $estadoNuevo === 'completada';
            $this->pdo->prepare('UPDATE contratos_asignaciones SET departamento_id=?,estado=?,completada_por=?,completada_at=? WHERE id=?')
                ->execute([$departamentoId,$estadoNuevo,$completada?$usuarioId:null,$completada?$fecha.' '.date('H:i:s'):null,$id]);
            $this->pdo->prepare('INSERT INTO contratos_asignacion_historial
                (asignacion_id,estado_anterior,estado_nuevo,fecha_evento,departamento_id,comentario,usuario_id)
                VALUES(?,?,?,?,?,?,?)')->execute([$id,$asignacion['estado'],$estadoNuevo,$fecha,$departamentoId,$comentario?:null,$usuarioId]);
            $this->pdo->commit();
            return ['asignacion_id'=>$id,'registro_id'=>$registroId,'estado_anterior'=>$asignacion['estado'],'estado_nuevo'=>$estadoNuevo];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }
}
