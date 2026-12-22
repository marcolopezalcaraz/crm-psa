<?php

final class VideoCatalog
{
    private const VIDEOS = [
        'flujo-general-crm' => [
            'titulo' => 'Flujo general del CRM',
            'descripcion' => 'Recorrido completo desde el prospecto hasta el contrato.',
            'categoria' => 'CRM',
            'archivo' => 'flujo-general-crm.mp4',
            'orden' => 10,
        ],
        'registrar-actividades' => [
            'titulo' => 'Cómo registrar actividades',
            'descripcion' => 'Carga de actividades generales y vinculadas a contratos.',
            'categoria' => 'Actividades',
            'archivo' => 'registrar-actividades.mp4',
            'orden' => 20,
        ],
        'prospectos-oportunidades' => [
            'titulo' => 'Prospectos y oportunidades',
            'descripcion' => 'Creación de prospectos y seguimiento de oportunidades comerciales.',
            'categoria' => 'CRM',
            'archivo' => 'prospectos-oportunidades.mp4',
            'orden' => 30,
        ],
        'clientes-contratos' => [
            'titulo' => 'Clientes y contratos',
            'descripcion' => 'Conversión a cliente, creación del contrato y control de horas.',
            'categoria' => 'Contratos',
            'archivo' => 'clientes-contratos.mp4',
            'orden' => 40,
        ],
        'asignacion-por-contrato' => [
            'titulo' => 'Asignación por contrato',
            'descripcion' => 'Ejecuciones, equipo asignado y carga de horas contractuales.',
            'categoria' => 'Contratos',
            'archivo' => 'asignacion-por-contrato.mp4',
            'orden' => 50,
        ],
    ];

    public static function all(string $projectRoot): array
    {
        $videos = [];
        foreach (self::VIDEOS as $id => $video) {
            $video['id'] = $id;
            $video['disponible'] = is_file(self::path($projectRoot, $video['archivo']));
            $videos[] = $video;
        }
        usort($videos, static fn(array $a, array $b): int => $a['orden'] <=> $b['orden']);
        return $videos;
    }

    public static function find(string $projectRoot, string $id): ?array
    {
        if (!isset(self::VIDEOS[$id])) {
            return null;
        }
        $video = self::VIDEOS[$id];
        $video['id'] = $id;
        $video['ruta'] = self::path($projectRoot, $video['archivo']);
        $video['disponible'] = is_file($video['ruta']);
        return $video;
    }

    private static function path(string $projectRoot, string $archivo): string
    {
        return $projectRoot.'/storage/media/tutoriales/'.$archivo;
    }
}
