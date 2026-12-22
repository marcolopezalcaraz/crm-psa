<?php

final class NotificationRoutes
{
    public static function dashboard(array $query = []): string { return self::url('/notificaciones', $query); }
    public static function configuracion(array $query = []): string { return self::url('/notificaciones/configuracion', $query); }
    public static function marcarLeida(): string { return self::url('/notificaciones/marcar-leida'); }

    private static function url(string $clean, array $query = []): string
    {
        $path = $clean;
        return $query === [] ? $path : $path.'?'.http_build_query($query);
    }
}
