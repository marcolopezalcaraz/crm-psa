<?php

final class CotizadorCatalog
{
    public const IVA = 0.10;
    public const GASTO_ADMINISTRATIVO = 0.15;
    public const MARGEN_MINIMO = 0.25;
    public const RECARGO_DEPENDENCIA = 0.30;
    public const HORAS_DIA = 8;

    public static function cargos(): array
    {
        return ['Junior', 'Senior', 'Supervisión', 'Gerente', 'Socio Director'];
    }

    public static function areas(): array
    {
        $comunes = [
            'Supervisión' => 6400000 / 160 * 1.30,
            'Gerente' => 8000000 / 160 * 1.30,
            'Socio Director' => 11200000 / 160,
        ];
        return [
            'Auditoría' => [
                'costos_hora' => [
                    'Junior' => 3200000 / 160 * 1.30,
                    'Senior' => 4800000 / 160 * 1.30,
                ] + $comunes,
                'servicios' => [
                    'Auditoría Pequeña' => ['modo' => 'proyecto', 'horas' => [36, 30, 0, 4, 2]],
                    'Auditoría Mediana' => ['modo' => 'proyecto', 'horas' => [72, 64, 0, 8, 4]],
                    'Auditoría Corporativa' => ['modo' => 'proyecto', 'horas' => [140, 90, 0, 16, 6]],
                    'Auditoría Interna' => ['modo' => 'mensual', 'horas' => [30, 30, 0, 6, 4]],
                    'Due Diligence' => ['modo' => 'proyecto', 'horas' => [50, 40, 20, 10, 0]],
                ],
            ],
            'Outsourcing' => [
                'costos_hora' => [
                    'Junior' => 3200000 / 160 * 1.30,
                    'Senior' => 4800000 / 160 * 1.30,
                ] + $comunes,
                'servicios' => [
                    'Outsourcing Contable Unipersonal' => ['modo' => 'mensual', 'horas' => [8, 2, 1, 0, 0]],
                    'Outsourcing Contable Pequeña' => ['modo' => 'mensual', 'horas' => [16, 6, 3, 0, 2]],
                    'Outsourcing Contable Mediana' => ['modo' => 'mensual', 'horas' => [32, 8, 4, 0, 4]],
                    'Outsourcing Nómina de Personas' => ['modo' => 'mensual', 'horas' => [16, 10, 5, 0, 2]],
                ],
            ],
            'Tributarios' => [
                'costos_hora' => [
                    'Junior' => 3200000 / 160 * 1.30,
                    'Senior' => 4800000 / 160 * 1.30,
                ] + $comunes,
                'servicios' => [
                    'Servicios tributarios' => ['modo' => 'proyecto', 'horas' => [16, 16, 0, 4, 0]],
                    'Recupero de Crédito Fiscal IVA/IRE' => ['modo' => 'recupero', 'horas' => [0, 40, 0, 10, 2]],
                ],
            ],
            'Consultoría' => [
                'costos_hora' => [
                    'Junior' => 3200000 / 160 * 1.30,
                    'Senior' => 4800000 / 160 * 1.30,
                ] + $comunes,
                'servicios' => [
                    'Consultoría' => ['modo' => 'proyecto', 'horas' => [20, 20, 10, 6, 0]],
                    'Consultoría Gob. Corporativo' => ['modo' => 'proyecto', 'horas' => [15, 25, 15, 10, 0]],
                ],
            ],
        ];
    }

    public static function servicio(string $area, string $servicio): array
    {
        $areas = self::areas();
        if (!isset($areas[$area]['servicios'][$servicio])) {
            throw new InvalidArgumentException('El área o el servicio seleccionado no es válido.');
        }
        return $areas[$area]['servicios'][$servicio];
    }

    public static function paraJavascript(): array
    {
        return [
            'cargos' => self::cargos(),
            'areas' => self::areas(),
            'parametros' => [
                'iva' => self::IVA,
                'gasto_administrativo' => self::GASTO_ADMINISTRATIVO,
                'margen_minimo' => self::MARGEN_MINIMO,
                'recargo_dependencia' => self::RECARGO_DEPENDENCIA,
                'horas_dia' => self::HORAS_DIA,
            ],
        ];
    }
}
