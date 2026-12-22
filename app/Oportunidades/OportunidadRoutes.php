<?php

final class OportunidadRoutes
{
    public static function dashboard(array $query=[]):string{return self::url('/oportunidades',$query);}
    public static function nueva(array $query=[]):string{return self::url('/oportunidades/nueva',$query);}
    public static function editar(int $id,array $query=[]):string{return self::url('/oportunidades/editar',['id'=>$id]+$query);}
    public static function propuestas(array $query=[]):string{return self::url('/oportunidades/propuestas',$query);}
    public static function eliminar():string{return self::url('/oportunidades/eliminar');}
    public static function convertir():string{return self::url('/oportunidades/convertir');}
    public static function documento(int $id,bool $ver=false):string{return self::url('/oportunidades/documento',['id'=>$id]+($ver?['ver'=>1]:[]));}
    public static function exportar():string{return self::url('/oportunidades/propuestas/exportar');}

    private static function url(string $clean,array $query=[]):string
    {
        $path=$clean;
        return $query?$path.'?'.http_build_query($query):$path;
    }
}
