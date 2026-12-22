<?php

final class CotizadorRoutes
{
    public static function dashboard(array $query = []): string
    {
        $path = '/cotizador';
        return $query ? $path . '?' . http_build_query($query) : $path;
    }
}
