<?php
final class ActividadRoutes
{
    private static function url(string $clean,array $query=[]):string{$path=$clean;return$query?$path.'?'.http_build_query($query):$path;}
    public static function dashboardUsuario(array$query=[]):string{return self::url('/mi-dashboard',$query);}
    public static function dashboardAgente(array$query=[]):string{return self::url('/dashboard-actividades',$query);}
    public static function perfil(array$query=[]):string{return self::url('/perfil',$query);}
    public static function perfilAdmin(array$query=[]):string{return self::url('/perfil/admin',$query);}
    public static function historial(array$query=[]):string{return self::url('/perfil/historial',$query);}
    public static function calendario(array$query=[]):string{return self::url('/perfil/calendario',$query);}
    public static function detallado(bool $admin=false,array$query=[]):string{return self::url($admin?'/actividades/detallado/admin':'/actividades/detallado',$query);}
    public static function registros(bool $admin=false,array$query=[]):string{return self::url($admin?'/actividades/registros/admin':'/actividades/registros',$query);}
    public static function registrar(array$query=[]):string{return self::url('/actividades/registrar',$query);}
    public static function crm(array$query=[]):string{return self::url('/actividades/crm',$query);}
    public static function crmEditar(int$id,array$query=[]):string{return self::url('/actividades/crm/editar',['id'=>$id]+$query);}
    public static function crmEliminar(int$id,array$query=[]):string{return self::url('/actividades/crm/eliminar',['id'=>$id]+$query);}
    public static function eliminar(array$query=[]):string{return self::url('/actividades/eliminar',$query);}
    public static function enviarEmail(array$query=[]):string{return self::url('/actividades/enviar-email',$query);}
}
