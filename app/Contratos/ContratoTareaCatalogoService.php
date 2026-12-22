<?php

final class ContratoTareaCatalogoService
{
    public function __construct(private ContratoTareaCatalogoRepository $repo) {}

    public function guardar(array $post, int $actorId): int
    {
        $datos = [
            'id' => (int) ($post['id'] ?? 0),
            'nombre' => mb_substr(trim((string) ($post['nombre'] ?? '')), 0, 180),
            'descripcion' => trim((string) ($post['descripcion'] ?? '')) ?: null,
            'departamento_id' => null,
            'actividad_id' => null,
            'horas_estimadas' => null,
            'activo' => isset($post['activo']) ? 1 : 0,
        ];
        if ($datos['nombre'] === '') throw new InvalidArgumentException('El nombre de la tarea es obligatorio.');
        return $this->repo->guardar($datos, $actorId);
    }
}
