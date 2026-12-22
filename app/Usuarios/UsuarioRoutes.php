<?php
final class UsuarioRoutes
{
    public static function dashboard(array $query=[]):string
    {
        $path='/usuarios';
        return $query?$path.'?'.http_build_query($query):$path;
    }

    public static function permisos(array $query=[]):string
    {
        $path='/administracion/permisos';
        return $query?$path.'?'.http_build_query($query):$path;
    }
}
