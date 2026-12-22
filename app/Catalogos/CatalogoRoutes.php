<?php
final class CatalogoRoutes
{
    public static function actividades(array$q=[]):string{return self::url('/catalogos/actividades',$q);}
    public static function servicios(array$q=[]):string{return self::url('/catalogos/servicios',$q);}
    public static function categorias(array$q=[]):string{return self::url('/administracion/categorias',$q);}
    public static function entes(array$q=[]):string{return self::url('/administracion/entes',$q);}
    public static function rubros(array$q=[]):string{return self::url('/administracion/rubros',$q);}
    private static function url(string$clean,array$q):string{$path=$clean;return$q?$path.'?'.http_build_query($q):$path;}
}
