<?php

final class SeguimientoService
{
    private const ESTADOS = ['Pendiente', 'En Proceso', 'Completado', 'Cancelado'];
    private const RESULTADOS = ['Pendiente', 'Positivo', 'Neutral', 'Negativo'];
    private const TIPOS = ['Llamada', 'Email', 'Reunión', 'Propuesta', 'Seguimiento', 'Otro'];

    public function __construct(private SeguimientoRepository $repo) {}

    public static function estaCerrado(array $seguimiento): bool
    {
        return in_array((string)($seguimiento['estado'] ?? ''), ['Completado', 'Cancelado'], true);
    }

    public function crear(array $post): int
    {
        $post['estado'] = 'Pendiente';
        $post['resultado'] = 'Pendiente';
        $datos = $this->normalizar($post);
        $this->validar($datos);
        return $this->repo->crear($datos);
    }

    public function actualizar(int $id, array $post): void
    {
        $actual = $this->repo->buscar($id);
        if ($id < 1 || !$actual) {
            throw new InvalidArgumentException('El seguimiento no existe.');
        }
        if (self::estaCerrado($actual)) {
            throw new InvalidArgumentException('El seguimiento ya está cerrado y se conserva como historial.');
        }
        $datos = $this->normalizar($post);
        $this->validar($datos);
        $this->validarCierre($datos);
        $this->repo->actualizar($id, $datos);
    }

    public function eliminar(int $id): void
    {
        $actual = $this->repo->buscar($id);
        if ($id < 1 || !$actual) {
            throw new InvalidArgumentException('Seguimiento no encontrado.');
        }
        if (self::estaCerrado($actual)) {
            throw new InvalidArgumentException('Un seguimiento cerrado no puede eliminarse porque forma parte del historial comercial.');
        }
        $this->repo->eliminar($id);
    }

    private function normalizar(array $post): array
    {
        return [
            'cliente_id' => (int)($post['cliente_id'] ?? 0),
            'responsable_id' => (int)($post['responsable_id'] ?? 0),
            'fecha_seguimiento' => trim((string)($post['fecha_seguimiento'] ?? '')),
            'fecha_proximo_seguimiento' => trim((string)($post['fecha_proximo_seguimiento'] ?? '')) ?: null,
            'tipo_seguimiento' => trim((string)($post['tipo_seguimiento'] ?? 'Seguimiento')),
            'estado' => trim((string)($post['estado'] ?? 'Pendiente')),
            'asunto' => trim((string)($post['asunto'] ?? '')),
            'descripcion' => trim((string)($post['descripcion'] ?? '')),
            'resultado' => trim((string)($post['resultado'] ?? 'Pendiente')) ?: 'Pendiente',
            'acciones_realizadas' => trim((string)($post['acciones_realizadas'] ?? '')),
            'acciones_pendientes' => trim((string)($post['acciones_pendientes'] ?? '')),
            'observaciones' => trim((string)($post['observaciones'] ?? '')),
            'valor_potencial' => ($post['valor_potencial'] ?? '') === '' ? null : (float)$post['valor_potencial'],
        ];
    }

    private function validar(array $datos): void
    {
        foreach (['fecha_seguimiento', 'tipo_seguimiento', 'estado', 'asunto', 'descripcion'] as $campo) {
            if ($datos[$campo] === '') {
                throw new InvalidArgumentException('Todos los campos obligatorios deben estar completos.');
            }
        }
        if (!in_array($datos['estado'], self::ESTADOS, true) || !in_array($datos['resultado'], self::RESULTADOS, true)) {
            throw new InvalidArgumentException('El estado o resultado seleccionado no es válido.');
        }
        if (!in_array($datos['tipo_seguimiento'], self::TIPOS, true)) {
            throw new InvalidArgumentException('El tipo de seguimiento seleccionado no es válido.');
        }
        if (!$this->repo->referenciaValida('clientes', $datos['cliente_id'])) {
            throw new InvalidArgumentException('El cliente seleccionado no existe.');
        }
        if (!$this->repo->referenciaValida('users', $datos['responsable_id'])) {
            throw new InvalidArgumentException('El responsable seleccionado no existe o est&aacute; inactivo.');
        }
        if ($datos['fecha_proximo_seguimiento'] !== null && $datos['fecha_proximo_seguimiento'] < $datos['fecha_seguimiento']) {
            throw new InvalidArgumentException('La próxima fecha no puede ser anterior al seguimiento.');
        }
        if ($datos['valor_potencial'] !== null && $datos['valor_potencial'] < 0) {
            throw new InvalidArgumentException('El valor potencial no puede ser negativo.');
        }
    }

    private function validarCierre(array $datos): void
    {
        if ($datos['estado'] === 'Completado') {
            if ($datos['resultado'] === 'Pendiente') {
                throw new InvalidArgumentException('Para completar el seguimiento debe indicar un resultado.');
            }
            if ($datos['acciones_realizadas'] === '') {
                throw new InvalidArgumentException('Para completar el seguimiento debe describir la acción realizada.');
            }
        } elseif ($datos['estado'] === 'Cancelado' && $datos['observaciones'] === '') {
            throw new InvalidArgumentException('Para cancelar el seguimiento debe indicar el motivo en observaciones.');
        } elseif (in_array($datos['estado'], ['Pendiente', 'En Proceso'], true) && $datos['resultado'] !== 'Pendiente') {
            throw new InvalidArgumentException('Un seguimiento abierto debe mantener el resultado Pendiente.');
        }
    }
}
