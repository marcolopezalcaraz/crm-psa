<?php

final class ProspectoRoutes
{
    public static function dashboard(array $query = []): string { return self::url('/prospectos', $query); }
    public static function nuevo(array $query = []): string { return self::url('/prospectos/nuevo', $query); }
    public static function editar(int $id, array $query = []): string { return self::url('/prospectos/editar', ['id'=>$id] + $query); }
    public static function ver(int $id): string { return self::url('/prospectos/ver', ['id'=>$id]); }
    public static function eliminar(int $id): string { return self::url('/prospectos/eliminar', ['id'=>$id]); }

    private static function url(string $cleanPath, array $query): string
    {
        $path = $cleanPath;
        return $query ? $path.'?'.http_build_query($query) : $path;
    }
}
