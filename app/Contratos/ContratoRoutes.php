<?php

final class ContratoRoutes
{
    public static function dashboard(array $query=[]):string{return self::url('/contratos',$query);}
    public static function nuevo(array $query=[]):string{return self::url('/contratos/nuevo',$query);}
    public static function editar(int $id,array $query=[]):string{return self::url('/contratos/editar',['id'=>$id]+$query);}
    public static function detalle(int $id,array $query=[]):string{return self::url('/contratos/ver',['id'=>$id]+$query);}
    public static function documento(int $id):string{return self::url('/contratos/documento',['id'=>$id]);}
    public static function eliminar(int $id,array $query=[]):string{return self::url('/contratos/eliminar',['id'=>$id]+$query);}
    public static function estadisticas(array $query=[]):string{return self::url('/contratos/estadisticas',$query);}
    public static function asignaciones(array $query=[]):string{return self::url('/contratos/asignaciones',$query);}
    public static function ejecuciones(int $contratoId,array $query=[]):string{return self::url('/contratos/ejecuciones',['contrato_id'=>$contratoId]+$query);}
    public static function ejecucion(int $id,array $query=[]):string{return self::url('/contratos/ejecuciones/ver',['id'=>$id]+$query);}
    public static function asignacionNueva(int $ejecucionId,array $query=[]):string{return self::url('/contratos/asignaciones/nueva',['ejecucion_id'=>$ejecucionId]+$query);}
    public static function asignacion(int $id,array $query=[]):string{return self::url('/contratos/asignaciones/ver',['id'=>$id]+$query);}
    public static function asignacionesContrato(int $contratoId,array $query=[]):string{return self::url('/contratos/asignaciones/ver',['contrato_id'=>$contratoId]+$query);}
    public static function participante(int $contratoId,int $usuarioId,array $query=[]):string{return self::url('/contratos/asignaciones/participante',['contrato_id'=>$contratoId,'usuario_id'=>$usuarioId]+$query);}
    public static function asignacionEditar(int $id,array $query=[]):string{return self::url('/contratos/asignaciones/editar',['id'=>$id]+$query);}
    public static function asignacionEliminar(int $id,array $query=[]):string{return self::url('/contratos/asignaciones/eliminar',['id'=>$id]+$query);}
    public static function misAsignaciones(array $query=[]):string{return self::url('/mis-asignaciones',$query);}
    public static function catalogoTareas(array $query=[]):string{return self::url('/administracion/tareas-contractuales',$query);}
    public static function exportarMisTareas(array $query=[]):string{return self::url('/mis-asignaciones/exportar',$query);}

    private static function url(string $clean,array $query=[]):string
    {
        $path=$clean;
        return $query?$path.'?'.http_build_query($query):$path;
    }
}
