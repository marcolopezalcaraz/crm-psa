<?php

final class ContratoEconomicoRoutes
{
    public static function administracion(array $query = []): string
    {
        return self::url('/administracion/control-economico', $query);
    }

    public static function contrato(int $contratoId, array $query = []): string
    {
        return self::url('/contratos/control-economico', ['id' => $contratoId] + $query);
    }

    private static function url(string $clean, array $query): string
    {
        $path = $clean;
        return $query ? $path . '?' . http_build_query($query) : $path;
    }
}
