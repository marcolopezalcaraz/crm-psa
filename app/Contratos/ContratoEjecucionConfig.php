<?php
final class ContratoEjecucionConfig
{
    public const ESTADOS=['borrador','planificada','en_progreso','pausada','completada','cancelada'];
    public static function etiqueta(string $estado):string{return['borrador'=>'Borrador','planificada'=>'Planificada','en_progreso'=>'En progreso','pausada'=>'Pausada','completada'=>'Completada','cancelada'=>'Cancelada'][$estado]??$estado;}
    public static function badge(string $estado):string{return['borrador'=>'secondary','planificada'=>'info','en_progreso'=>'primary','pausada'=>'warning','completada'=>'success','cancelada'=>'danger'][$estado]??'secondary';}
    public static function cerrada(string $estado):bool{return in_array($estado,['completada','cancelada'],true);}
    public static function pausada(string $estado):bool{return $estado==='pausada';}
    public static function admiteHoras(string $estado):bool{return !self::cerrada($estado)&&!self::pausada($estado);}
}
