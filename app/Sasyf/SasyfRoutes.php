<?php

final class SasyfRoutes
{
    public static function dashboard(array $query = []): string
    {
        $path = '/integraciones/sasyf';
        return $query ? $path . '?' . http_build_query($query) : $path;
    }
}
