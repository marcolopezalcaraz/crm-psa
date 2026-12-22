<?php

final class ProyectoRoutes
{
    public static function index(array $query = []): string { return self::url('/proyectos', $query); }
    public static function crear(array $query = []): string { return self::url('/proyectos/nuevo', $query); }
    public static function editar(array $query = []): string { return self::url('/proyectos/editar', $query); }
    public static function ver(array $query = []): string { return self::url('/proyectos/ver', $query); }
    public static function archivar(array $query = []): string { return self::url('/proyectos/archivar', $query); }
    public static function tablero(array $query = []): string { return self::url('/proyectos/tablero', $query); }
    public static function misTareas(array $query = []): string { return self::url('/proyectos/mis-tareas', $query); }
    public static function editarTarea(array $query = []): string { return self::url('/proyectos/tareas/editar', $query); }
    public static function eliminarTarea(array $query = []): string { return self::url('/proyectos/tareas/eliminar', $query); }
    public static function actualizarEstadoTarea(): string { return self::url('/proyectos/tareas/estado'); }

    private static function url(string $clean, array $query = []): string
    {
        $path = $clean;
        return $query === [] ? $path : $path.'?'.http_build_query($query);
    }
}
