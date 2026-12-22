<?php

final class ContratoAsignacionService
{
    private bool $ultimaCreacionNueva = true;

    public function __construct(private PDO $pdo, private ContratoAsignacionRepository $repo) {}

    public function ultimaCreacionFueNueva(): bool
    {
        return $this->ultimaCreacionNueva;
    }

    public function crear(array $post, int $actorId, string $actorNombre, bool $tienePermisoBase = false): int
    {
        $datos = $this->normalizar($post);
        [$contrato, $ejecucion] = $this->validarContexto($datos, $actorId, $actorNombre, $tienePermisoBase);
        $this->aplicarCatalogo($datos);
        $this->validarResponsablesCreacion($datos, $actorId, $actorNombre, $tienePermisoBase);
        $this->validar($datos, false, $ejecucion);
        if ($datos['titulo'] === '') {
            $nombres = $this->repo->nombresUsuarios($datos['responsables_ids']);
            $datos['titulo'] = contratos_asignaciones_generar_titulo(
                $contrato['numero_contrato'],
                $datos['catalogo_nombre'] ?? null,
                implode(', ', $nombres)
            );
        }
        $this->ultimaCreacionNueva = true;
        try {
            return $this->tx(function () use ($datos, $actorId, $ejecucion) {
                $id = $this->repo->crear($datos, $actorId);
                $this->repo->sincronizarResponsables($id, $datos['responsables_ids'], $datos['usuario_id'], $actorId);
                if ($ejecucion['estado'] === 'planificada') {
                    $this->pdo->prepare("UPDATE contratos_ejecuciones SET estado = 'en_progreso' WHERE id = ?")->execute([$ejecucion['id']]);
                }
                return $id;
            });
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $existente = $this->repo->idPorIdempotencyKey($datos['idempotency_key']);
                if ($existente > 0) {
                    $this->ultimaCreacionNueva = false;
                    return $existente;
                }
            }
            throw $e;
        }
    }

    public function actualizar(int $id, array $post, int $actorId, string $actorNombre, bool $tienePermisoBase = false): array
    {
        $actual = $this->repo->buscar($id);
        if (!$actual || ($actual['tipo'] ?? 'tarea') !== 'tarea') throw new InvalidArgumentException('Tarea contractual no encontrada.');
        if (!ContratoTaskPolicy::puedeEditarTarea($this->pdo, $actorId, $actorNombre, $actual, $tienePermisoBase)) {
            throw new InvalidArgumentException('No tiene permiso para modificar esta tarea.');
        }
        if ($actual['ejecucion_estado'] && ContratoEjecucionConfig::cerrada($actual['ejecucion_estado'])) {
            throw new InvalidArgumentException('La ejecución está cerrada y no admite cambios.');
        }
        $datos = $this->normalizar(array_merge($post, [
            'contrato_id' => $actual['contrato_id'],
            'ejecucion_id' => $actual['ejecucion_id'],
        ]));
        $ejecucion = $this->repo->ejecucion((int) $actual['ejecucion_id']);
        $this->aplicarCatalogo($datos, false);
        if (!ContratoTaskPolicy::responsablesPermitidos(
            $this->pdo,
            $actorId,
            $actorNombre,
            (int) $actual['ejecucion_id'],
            $datos['responsables_ids'],
            $tienePermisoBase
        )) {
            throw new InvalidArgumentException('Solo puede asignar responsables habilitados para esta ejecución.');
        }
        $this->validar($datos, true, $ejecucion ?: []);
        if ($datos['estado'] === 'cancelada' && !in_array($datos['cancelacion_horas'], CONTRATOS_ASIGNACIONES_CANCELACION_HORAS, true)) {
            throw new InvalidArgumentException('Al cancelar indique si las horas se mantienen o se excluyen.');
        }
        if ($datos['estado'] !== 'cancelada') $datos['cancelacion_horas'] = null;
        $this->tx(function () use ($id, $datos, $actorId) {
            $this->repo->actualizar($id, $datos, $actorId);
            $this->repo->sincronizarResponsables($id, $datos['responsables_ids'], $datos['usuario_id'], $actorId);
        });
        return ['estado_anterior' => $actual['estado'], 'estado_nuevo' => $datos['estado']];
    }

    public function habilitarUsuario(array $post, int $actorId, string $actorNombre): int
    {
        $ejecucionId = (int) ($post['ejecucion_id'] ?? 0);
        $usuarioId = (int) ($post['usuario_id'] ?? 0);
        $ejecucion = $this->repo->ejecucion($ejecucionId);
        if (!$ejecucion) throw new InvalidArgumentException('Ejecución no encontrada.');
        $contratoId = (int) $ejecucion['contrato_id'];
        $contrato = $this->repo->contrato($contratoId);
        if (!$contrato || !contratos_asignaciones_contrato_es_vigente($contrato['estado'])) throw new InvalidArgumentException('El contrato no está vigente.');
        if (ContratoEjecucionConfig::cerrada($ejecucion['estado'])) throw new InvalidArgumentException('La ejecución está cerrada.');
        if (!contratos_asignaciones_puede_gestionar_contrato($this->pdo, $actorId, $actorNombre, $contratoId)) throw new InvalidArgumentException('No tiene permiso para gestionar ese contrato.');
        $this->validarResponsables($contratoId, [$usuarioId]);
        if ($this->repo->accesoExistente($ejecucionId, $usuarioId)) throw new InvalidArgumentException('El usuario ya está habilitado en esta ejecución.');
        $nombre = $this->repo->nombreUsuario($usuarioId);
        if ($nombre === '') throw new InvalidArgumentException('Usuario no encontrado o inactivo.');
        $datos = [
            'contrato_id' => $contratoId, 'ejecucion_id' => $ejecucionId, 'tipo' => 'acceso',
            'usuario_id' => $usuarioId, 'responsables_ids' => [$usuarioId],
            'departamento_id' => null, 'actividad_id' => null, 'tarea_catalogo_id' => null,
            'titulo' => $contrato['numero_contrato'] . ' | ' . $nombre,
            'descripcion' => 'Participante habilitado para registrar actividades en la ejecución.',
            'horas_estimadas' => null, 'fecha_inicio' => null, 'fecha_limite' => null,
            'estado' => 'en_progreso', 'cancelacion_horas' => null,
        ];
        return $this->tx(function () use ($datos, $actorId, $ejecucion) {
            $id = $this->repo->crear($datos, $actorId);
            $this->repo->sincronizarResponsables($id, $datos['responsables_ids'], $datos['usuario_id'], $actorId);
            if ($ejecucion['estado'] === 'planificada') {
                $this->pdo->prepare("UPDATE contratos_ejecuciones SET estado = 'en_progreso' WHERE id = ?")->execute([$ejecucion['id']]);
            }
            return $id;
        });
    }

    public function eliminar(int $id, int $actorId, string $actorNombre): void
    {
        $actual = $this->repo->buscar($id);
        if (!$actual) throw new InvalidArgumentException('Asignación no encontrada.');
        if (!contratos_asignaciones_puede_gestionar_contrato($this->pdo, $actorId, $actorNombre, (int) $actual['contrato_id'])) throw new InvalidArgumentException('No tiene permiso para eliminar esta asignación.');
        if ($actual['ejecucion_estado'] && ContratoEjecucionConfig::cerrada($actual['ejecucion_estado'])) throw new InvalidArgumentException('La ejecución está cerrada y no admite cambios.');
        $cantidad = $this->repo->cantidadRegistros($id);
        if ($cantidad > 0) throw new InvalidArgumentException("No se puede eliminar porque conserva {$cantidad} registros de horas. Cancele la tarea para preservar el historial.");
        $this->tx(fn() => $this->repo->eliminar($id));
    }

    public function normalizar(array $post): array
    {
        $responsables = array_values(array_unique(array_filter(array_map('intval', (array) ($post['responsables_ids'] ?? [])))));
        $usuarioIndividual = (int) ($post['usuario_id'] ?? 0);
        if (!$responsables && $usuarioIndividual > 0) $responsables = [$usuarioIndividual];
        return [
            'contrato_id' => (int) ($post['contrato_id'] ?? 0),
            'ejecucion_id' => (int) ($post['ejecucion_id'] ?? 0),
            'tipo' => 'tarea',
            'usuario_id' => $responsables[0] ?? 0,
            'responsables_ids' => $responsables,
            'departamento_id' => null,
            'actividad_id' => null,
            'tarea_catalogo_id' => !empty($post['tarea_catalogo_id']) ? (int) $post['tarea_catalogo_id'] : null,
            'titulo' => trim((string) ($post['titulo'] ?? '')),
            'descripcion' => trim((string) ($post['descripcion'] ?? '')) ?: null,
            'horas_estimadas' => ($post['horas_estimadas'] ?? '') !== '' ? (float) $post['horas_estimadas'] : null,
            'fecha_inicio' => !empty($post['fecha_inicio']) ? (string) $post['fecha_inicio'] : null,
            'fecha_limite' => !empty($post['fecha_limite']) ? (string) $post['fecha_limite'] : null,
            'estado' => (string) ($post['estado'] ?? 'pendiente'),
            'cancelacion_horas' => $post['cancelacion_horas'] ?? null,
            'idempotency_key' => preg_match('/^[a-f0-9]{64}$/', (string) ($post['idempotency_key'] ?? ''))
                ? (string) $post['idempotency_key']
                : bin2hex(random_bytes(32)),
        ];
    }

    private function validarContexto(array $datos, int $actorId, string $actorNombre, bool $tienePermisoBase): array
    {
        $contrato = $this->repo->contrato($datos['contrato_id']);
        if (!$contrato) throw new InvalidArgumentException('Contrato no encontrado.');
        $ejecucion = $this->repo->ejecucion($datos['ejecucion_id']);
        if (!$ejecucion || (int) $ejecucion['contrato_id'] !== $datos['contrato_id']) throw new InvalidArgumentException('Seleccione una ejecución válida del contrato.');
        if (ContratoEjecucionConfig::cerrada($ejecucion['estado'])) throw new InvalidArgumentException('La ejecución está cerrada y no admite tareas.');
        if (!contratos_asignaciones_contrato_es_vigente($contrato['estado'])) throw new InvalidArgumentException('Solo se pueden planificar tareas en contratos vigentes.');
        if (!ContratoTaskPolicy::puedeCrearTarea($this->pdo, $actorId, $actorNombre, $datos['ejecucion_id'], $tienePermisoBase)) throw new InvalidArgumentException('No tiene permiso para crear tareas en esta ejecución.');
        return [$contrato, $ejecucion];
    }

    private function validarResponsablesCreacion(array $datos, int $actorId, string $actorNombre, bool $tienePermisoBase): void
    {
        if (!ContratoTaskPolicy::responsablesPermitidos(
            $this->pdo,
            $actorId,
            $actorNombre,
            $datos['ejecucion_id'],
            $datos['responsables_ids'],
            $tienePermisoBase
        )) {
            throw new InvalidArgumentException('Solo puede asignar Juniors o Seniors de su departamento habilitados en esta ejecución.');
        }
    }

    private function aplicarCatalogo(array &$datos, bool $aplicarValoresVacios = true): void
    {
        if (!$datos['tarea_catalogo_id']) return;
        $catalogo = $this->repo->catalogo($datos['tarea_catalogo_id']);
        if (!$catalogo || (!(int) $catalogo['activo'] && $aplicarValoresVacios)) throw new InvalidArgumentException('Seleccione una tarea activa del catálogo.');
        $datos['catalogo_nombre'] = $catalogo['nombre'];
        if ($datos['titulo'] === '') $datos['titulo'] = (string) $catalogo['nombre'];
        if ($datos['descripcion'] === null && !empty($catalogo['descripcion'])) $datos['descripcion'] = (string) $catalogo['descripcion'];
    }

    private function validarResponsables(int $contratoId, array $responsables): void
    {
        if (!$responsables) throw new InvalidArgumentException('Seleccione al menos un responsable.');
        $permitidos = contratos_asignaciones_ids_usuarios_contrato($this->pdo, $contratoId);
        if (array_diff($responsables, $permitidos)) throw new InvalidArgumentException('Todos los responsables deben pertenecer al equipo del contrato.');
    }

    private function validar(array $datos, bool $edicion, array $ejecucion): void
    {
        if ($datos['contrato_id'] < 1 || $datos['ejecucion_id'] < 1 || !$datos['responsables_ids']) throw new InvalidArgumentException('Complete ejecución y responsables.');
        if ($datos['titulo'] === '') throw new InvalidArgumentException('El título es obligatorio.');
        if (!in_array($datos['estado'], CONTRATOS_ASIGNACIONES_ESTADOS, true)) throw new InvalidArgumentException('Estado de tarea inválido.');
        if (!$edicion && !in_array($datos['estado'], ['pendiente', 'en_progreso'], true)) throw new InvalidArgumentException('Estado inicial inválido.');
        if (!$edicion && !preg_match('/^[a-f0-9]{64}$/', $datos['idempotency_key'])) throw new InvalidArgumentException('La solicitud de creación no es válida.');
        if ($datos['horas_estimadas'] !== null && $datos['horas_estimadas'] < 0) throw new InvalidArgumentException('Las horas estimadas no pueden ser negativas.');
        if ($datos['fecha_inicio'] && $datos['fecha_limite'] && $datos['fecha_limite'] < $datos['fecha_inicio']) throw new InvalidArgumentException('La fecha de vencimiento no puede ser anterior a la fecha de inicio.');
        if (!empty($ejecucion['periodo_desde']) && $datos['fecha_inicio'] && $datos['fecha_inicio'] < $ejecucion['periodo_desde']) throw new InvalidArgumentException('La fecha de inicio no puede ser anterior al período de la ejecución.');
        if (!empty($ejecucion['periodo_hasta']) && $datos['fecha_limite'] && $datos['fecha_limite'] > $ejecucion['periodo_hasta']) throw new InvalidArgumentException('La fecha de vencimiento no puede superar el período de la ejecución.');
    }

    private function tx(callable $operacion): mixed
    {
        $this->pdo->beginTransaction();
        try {
            $resultado = $operacion();
            $this->pdo->commit();
            return $resultado;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }
}
