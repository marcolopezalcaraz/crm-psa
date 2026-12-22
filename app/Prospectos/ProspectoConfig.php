<?php

final class ProspectoConfig
{
    public const ETAPAS_POR_ESTADO = [
        'Nuevo'=>'Prospección', 'Contactado'=>'Prospección', 'Calificado'=>'Propuesta',
        'Descartado'=>'Perdida', 'Convertido'=>'Cierre',
    ];
    public const PROBABILIDAD_ETAPA = [
        'Prospección'=>10, 'Calificación'=>25, 'Propuesta'=>50, 'Cierre'=>90, 'Perdida'=>0,
    ];
    public const PROBABILIDAD_FUENTE = [
        'Referido'=>40, 'Referido de Clientes'=>40, 'Referido de Empleados'=>40,
        'Referido de Socios'=>40, 'Referido de Terceros'=>40, 'Website'=>25, 'Evento'=>30,
        'Redes Sociales'=>20, 'Cold Call'=>15, 'Otro'=>20, 'Base de Datos'=>25,
        'Cliente Antiguo'=>35, 'Desconocido'=>10, 'Referenciamiento BKM/Logistik'=>30,
    ];
    public const AJUSTE_PRIORIDAD = ['Crítica'=>15, 'Alta'=>10, 'Media'=>0, 'Baja'=>-10];

    public static function etapa(string $estado): string
    {
        return self::ETAPAS_POR_ESTADO[$estado] ?? 'Prospección';
    }

    public static function paraJavascript(): array
    {
        return ['etapasPorEstado'=>self::ETAPAS_POR_ESTADO,
            'probabilidadEtapa'=>self::PROBABILIDAD_ETAPA,
            'probabilidadFuente'=>self::PROBABILIDAD_FUENTE,
            'ajustePrioridad'=>self::AJUSTE_PRIORIDAD];
    }
}
