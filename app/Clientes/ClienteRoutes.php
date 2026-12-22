<?php

final class ClienteRoutes
{
    public static function dashboard(array $query = []): string { return self::url('/clientes', $query); }
    public static function nuevo(array $query = []): string { return self::url('/clientes/nuevo', $query); }
    public static function editar(int $id, array $query = []): string { return self::url('/clientes/editar', ['id' => $id] + $query); }
    public static function guardar(): string { return self::url('/clientes/guardar'); }
    public static function actualizar(): string { return self::url('/clientes/actualizar'); }
    public static function estado(): string { return self::url('/clientes/estado'); }
    public static function catalogo(array $query=[]):string{return self::url('/administracion/clientes',$query);}
    public static function reporte(array $query=[]):string{return self::url('/reportes/clientes',$query);}
    public static function detalleReporte(array $query=[]):string{return self::url('/clientes/reporte/detalle',$query);}

    private static function url(string $clean, array $query = []): string
    {
        $path = $clean;
        return $query ? $path . '?' . http_build_query($query) : $path;
    }
}
