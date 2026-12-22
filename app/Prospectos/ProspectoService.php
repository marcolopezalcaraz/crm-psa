<?php

final class ProspectoService
{
    private PDO $pdo;
    private ProspectoRepository $repository;
    private ProspectoValidator $validator;
    private ProspectoContactosService $contactos;

    public function __construct(PDO $pdo, ProspectoRepository $repository, ProspectoValidator $validator, ProspectoContactosService $contactos)
    {
        $this->pdo = $pdo;
        $this->repository = $repository;
        $this->validator = $validator;
        $this->contactos = $contactos;
    }

    public function crearDesdeFormulario(array $post): int
    {
        $datos = $this->normalizar($post);
        $this->validator->validar($datos);
        if ($this->repository->existeRuc($datos['ruc'])) {
            throw new InvalidArgumentException('El RUC ya existe en la base de datos.');
        }
        return $this->guardar(null, $datos, $post);
    }

    public function actualizarDesdeFormulario(int $id, array $post): void
    {
        if (!$this->repository->buscarPorId($id)) {
            throw new InvalidArgumentException('El prospecto no existe.');
        }
        $datos = $this->normalizar($post);
        $this->validator->validar($datos);
        if ($this->repository->existeRuc($datos['ruc'], $id)) {
            throw new InvalidArgumentException('El RUC ya existe en otro prospecto.');
        }
        $this->guardar($id, $datos, $post);
    }

    public function eliminar(int $id, string $confirmacion): void
    {
        if ($confirmacion !== 'ELIMINAR') {
            throw new InvalidArgumentException('Confirmación de eliminación no válida.');
        }
        $prospecto = $this->repository->buscarPorId($id);
        if (!$prospecto) {
            throw new InvalidArgumentException('El prospecto no existe.');
        }
        if ($prospecto['estado'] === 'Convertido') {
            throw new InvalidArgumentException('No se puede eliminar un prospecto convertido.');
        }
        if ($this->repository->cantidadOportunidades($id) > 0) {
            throw new InvalidArgumentException('No se puede eliminar este prospecto porque tiene oportunidades ligadas.');
        }
        $this->repository->eliminar($id);
    }

    public function normalizar(array $post): array
    {
        $fuente = trim((string) ($post['fuente_contacto'] ?? ''));
        if ($fuente === 'Referido de Empleados') {
            $referida = trim((string) ($post['empresa_referida_empleado'] ?? ''));
        } elseif (in_array($fuente, ['Referido', 'Referido de Clientes'], true)) {
            $referida = trim((string) ($post['empresa_referida'] ?? ''));
        } elseif (in_array($fuente, ['Referido de Socios', 'Referido de Terceros'], true)) {
            $referida = trim((string) ($post['empresa_referida_texto'] ?? ''));
        } else {
            $referida = null;
        }

        $estado = trim((string) ($post['estado'] ?? 'Nuevo'));
        $etapa = crm_etapa_prospecto_desde_estado($estado);
        $fecha = trim((string) ($post['fecha_contacto'] ?? ''));
        $prioridad = trim((string) ($post['prioridad'] ?? 'Media'));
        $contactos = is_array($post['contactos_nombre'] ?? null) ? $post['contactos_nombre'] : [];

        return [
            'ruc' => trim((string) ($post['ruc'] ?? '')),
            'empresa' => trim((string) ($post['empresa'] ?? '')),
            'ente_id' => !empty($post['ente_id']) ? (int) $post['ente_id'] : null,
            'rubro_id' => !empty($post['rubro_id']) ? (int) $post['rubro_id'] : null,
            'email' => trim((string) ($post['email'] ?? '')),
            'telefono' => trim((string) ($post['telefono'] ?? '')),
            'direccion' => trim((string) ($post['direccion'] ?? '')),
            'ciudad' => trim((string) ($post['ciudad'] ?? '')),
            'fuente_contacto' => $fuente,
            'empresa_referida' => $referida,
            'fecha_contacto' => $fecha,
            'estado' => $estado,
            'probabilidad_conversion' => $this->calcularProbabilidad($etapa, $fuente, $prioridad, $contactos, $fecha),
            'valor_estimado' => !empty($post['valor_estimado']) ? str_replace('.', '', (string) $post['valor_estimado']) : null,
            'notas' => trim((string) ($post['notas'] ?? '')),
            'resumen' => trim((string) ($post['resumen'] ?? '')),
            'recomendacion' => trim((string) ($post['recomendacion'] ?? '')),
            'fecha_proximo_contacto' => !empty($post['fecha_proximo_contacto']) ? $post['fecha_proximo_contacto'] : null,
            'prioridad' => $prioridad,
            'responsable_id' => !empty($post['responsable_id']) ? (int) $post['responsable_id'] : null,
            'etapa_venta' => $etapa,
            'servicios' => array_values(array_unique(array_filter(array_map('intval', (array) ($post['servicios'] ?? []))))),
        ];
    }

    private function guardar(?int $id, array $datos, array $post): int
    {
        $propia = !$this->pdo->inTransaction();
        $savepoint = 'prospecto_guardar';
        if ($propia) {
            $this->pdo->beginTransaction();
        } else {
            $this->pdo->exec("SAVEPOINT {$savepoint}");
        }
        try {
            if ($id === null) {
                $id = $this->repository->crear($datos);
            } else {
                $this->repository->actualizar($id, $datos);
            }
            $this->repository->reemplazarServicios($id, $datos['servicios']);
            $this->contactos->sincronizar($id, $post);
            if ($propia) {
                $this->pdo->commit();
            } else {
                $this->pdo->exec("RELEASE SAVEPOINT {$savepoint}");
            }
            return $id;
        } catch (Throwable $e) {
            if ($propia && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            } elseif ($this->pdo->inTransaction()) {
                $this->pdo->exec("ROLLBACK TO SAVEPOINT {$savepoint}");
            }
            throw $e;
        }
    }

    private function calcularProbabilidad(string $etapa, string $fuente, string $prioridad, array $contactos, string $fecha): int
    {
        $contactosValidos = array_filter($contactos, static fn($nombre) => trim((string) $nombre) !== '');
        $dias = strtotime($fecha) === false ? 0 : (time() - strtotime($fecha)) / 86400;
        $valor = (ProspectoConfig::PROBABILIDAD_ETAPA[$etapa] ?? 10)
            + (ProspectoConfig::PROBABILIDAD_FUENTE[$fuente] ?? 20)
            + (ProspectoConfig::AJUSTE_PRIORIDAD[$prioridad] ?? 0)
            + count($contactosValidos) * 5 + max(-20, -($dias * 2));
        return (int) round(min(100, max(0, $valor)));
    }
}
