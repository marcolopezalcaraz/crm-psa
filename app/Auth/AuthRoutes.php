<?php

final class AuthRoutes
{
    public static function inicio(array $query = []): string
    {
        return self::url('/inicio', $query);
    }

    public static function login(array $query = []): string
    {
        return self::url('/acceso', $query);
    }

    public static function logout(): string
    {
        return self::url('/salir');
    }

    public static function recuperarPassword(): string
    {
        return self::url('/recuperar-password');
    }

    public static function restablecerPassword(array $query = []): string
    {
        return self::url('/restablecer-password', $query);
    }

    public static function cambiarPasswordObligatorio(): string
    {
        return self::url('/cambiar-password');
    }

    public static function accesoDenegado(): string
    {
        return self::url('/acceso-denegado');
    }

    public static function restablecerPasswordPublico(array $query = []): string
    {
        return self::appendQuery('/restablecer-password', $query);
    }

    private static function url(string $clean, array $query = []): string
    {
        $path = $clean;
        return self::appendQuery($path, $query);
    }

    private static function appendQuery(string $path, array $query): string
    {
        return $query === [] ? $path : $path.'?'.http_build_query($query);
    }
}
