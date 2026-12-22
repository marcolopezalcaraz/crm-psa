<?php

final class CotizadorService
{
    public function __construct(private PDO $pdo, private CotizadorRepository $repo) {}

    public function guardar(array $post, int $actorId): int
    {
        $calculo = $this->calcular($post);
        $calculo['cliente'] = mb_substr(trim((string) ($post['cliente'] ?? '')), 0, 180);
        $clienteTipo=in_array(($post['cliente_tipo']??''),['cliente','prospecto'],true)?(string)$post['cliente_tipo']:'cliente';
        $calculo['detalle']['cliente_tipo']=$clienteTipo;
        $calculo['responsable'] = mb_substr(trim((string) ($post['responsable'] ?? '')), 0, 180);
        $calculo['creado_por'] = $actorId;
        if ($calculo['cliente'] === '') {
            throw new InvalidArgumentException('Ingrese la razón social del cliente.');
        }
        if (!$this->repo->entidadCotizableExiste($calculo['cliente'],$clienteTipo)) {
            throw new InvalidArgumentException('Seleccione un cliente o cliente potencial vigente de la lista.');
        }
        if ($calculo['responsable'] !== '' && !$this->repo->administradorActivoExiste($calculo['responsable'])) {
            throw new InvalidArgumentException('Seleccione un administrador activo como responsable.');
        }
        $this->pdo->beginTransaction();
        try {
            $id = $this->repo->crear($calculo);
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function calcular(array $post): array
    {
        $area = trim((string) ($post['area'] ?? ''));
        $servicioNombre = trim((string) ($post['servicio'] ?? ''));
        $servicio = CotizadorCatalog::servicio($area, $servicioNombre);
        $areas = CotizadorCatalog::areas();
        $cargos = CotizadorCatalog::cargos();
        $costosHora = $areas[$area]['costos_hora'];
        $horas = [];
        foreach ($cargos as $indice => $cargo) {
            $horas[$cargo] = $this->numero(((array) ($post['horas'] ?? []))[$cargo] ?? $servicio['horas'][$indice]);
            if ($horas[$cargo] < 0 || $horas[$cargo] > 100000) {
                throw new InvalidArgumentException('Las horas por cargo no son válidas.');
            }
        }

        $detalleEspecial = [];
        if ($servicio['modo'] === 'recupero') {
            $documentos = $this->numero($post['documentos'] ?? 0);
            $productividad = max(1, $this->numero($post['productividad'] ?? 100));
            $diasAdicionales = max(0, $this->numero($post['dias_adicionales'] ?? 4));
            $diasJunior = $documentos > 0
                ? (int) ceil($documentos / $productividad) + (int) $diasAdicionales
                : 0;
            $horas['Junior'] = $diasJunior * CotizadorCatalog::HORAS_DIA;
            $detalleEspecial = [
                'ejercicio' => (int) ($post['ejercicio'] ?? date('Y')),
                'monto_recuperar' => max(0, $this->numero($post['monto_recuperar'] ?? 0)),
                'documentos' => $documentos,
                'productividad' => $productividad,
                'dias_adicionales' => $diasAdicionales,
                'dias_junior' => $diasJunior,
            ];
        }

        $salario = 0.0;
        $otrosLaborales = 0.0;
        $costoLaboral = 0.0;
        foreach ($cargos as $cargo) {
            $costo = $horas[$cargo] * $costosHora[$cargo];
            $costoLaboral += $costo;
            if ($cargo === 'Socio Director') {
                $salario += $costo;
            } else {
                $base = $costo / (1 + CotizadorCatalog::RECARGO_DEPENDENCIA);
                $salario += $base;
                $otrosLaborales += $costo - $base;
            }
        }

        $lugar = ($post['lugar'] ?? 'Capital') === 'Interior' ? 'Interior' : 'Capital';
        $gastosInterior = $lugar === 'Interior'
            ? max(0, $this->numero($post['viatico'] ?? 0)) + max(0, $this->numero($post['hospedaje'] ?? 0)) + max(0, $this->numero($post['combustible'] ?? 0))
            : 0.0;
        $denominador = 1 - CotizadorCatalog::GASTO_ADMINISTRATIVO - CotizadorCatalog::MARGEN_MINIMO;
        $precioSugeridoSinIva = $costoLaboral / $denominador + $gastosInterior;

        $participacionAsociados = 0.0;
        $participacionEquipo = 0.0;
        $honorarioFijo = 0.0;
        $honorarioVariable = 0.0;
        if ($servicio['modo'] === 'recupero') {
            $honorarioFijo = max(0, $this->numero($post['entrega_inicial'] ?? 0)) + max(0, $this->numero($post['entrega_final'] ?? 0));
            $honorarioVariable = $detalleEspecial['monto_recuperar'] * max(0, $this->numero($post['porcentaje_exito'] ?? 0)) / 100;
            $calculado = $honorarioFijo + $honorarioVariable;
            $precioFinalSinIva = max(0, $this->numero($post['precio_final_sin_iva'] ?? $calculado));
            if ($precioFinalSinIva <= 0) {
                $precioFinalSinIva = $calculado;
            }
            $participacionAsociados = $this->participacion($post['asociados_modo'] ?? 'no', $post['asociados_valor'] ?? 0, $precioFinalSinIva);
            $remanente = max(0, $precioFinalSinIva - $participacionAsociados);
            $participacionEquipo = $this->participacion($post['equipo_modo'] ?? 'no', $post['equipo_valor'] ?? 0, $remanente);
            $precioFinalConIva = $precioFinalSinIva * (1 + CotizadorCatalog::IVA);
        } else {
            $sugeridoConIva = $precioSugeridoSinIva * (1 + CotizadorCatalog::IVA);
            $precioFinalConIva = max(0, $this->numero($post['precio_final_con_iva'] ?? $sugeridoConIva));
            if ($precioFinalConIva <= 0) {
                $precioFinalConIva = $sugeridoConIva;
            }
            $precioFinalSinIva = $precioFinalConIva / (1 + CotizadorCatalog::IVA);
        }

        $iva = $precioFinalConIva - $precioFinalSinIva;
        $gastoAdministrativo = $precioFinalSinIva * CotizadorCatalog::GASTO_ADMINISTRATIVO;
        $margenNeto = $precioFinalSinIva - $salario - $otrosLaborales - $gastoAdministrativo
            - $gastosInterior - $participacionAsociados - $participacionEquipo;
        $margenPorcentaje = $precioFinalSinIva > 0 ? ($margenNeto / $precioFinalSinIva) * 100 : 0.0;
        $comision = 0.0;
        if (($post['tiene_comision'] ?? 'no') === 'si') {
            $comision = ($post['comision_modo'] ?? 'pct') === 'monto'
                ? max(0, $this->numero($post['comision_monto'] ?? 0))
                : $precioFinalConIva * max(0, $this->numero($post['comision_porcentaje'] ?? 0)) / 100;
        }

        return [
            'area' => $area, 'servicio' => $servicioNombre, 'modo' => $servicio['modo'], 'lugar' => $lugar,
            'precio_sugerido_sin_iva' => round($precioSugeridoSinIva, 2),
            'precio_final_sin_iva' => round($precioFinalSinIva, 2), 'iva' => round($iva, 2),
            'precio_final_con_iva' => round($precioFinalConIva, 2), 'comision' => round($comision, 2),
            'margen_neto' => round($margenNeto, 2), 'margen_porcentaje' => round($margenPorcentaje, 2),
            'detalle' => [
                'horas' => $horas, 'costos_hora' => $costosHora, 'salario' => round($salario, 2),
                'otros_laborales' => round($otrosLaborales, 2), 'costo_laboral' => round($costoLaboral, 2),
                'gastos_interior' => round($gastosInterior, 2), 'gasto_administrativo' => round($gastoAdministrativo, 2),
                'participacion_asociados' => round($participacionAsociados, 2), 'participacion_equipo' => round($participacionEquipo, 2),
                'honorario_fijo' => round($honorarioFijo, 2), 'honorario_variable' => round($honorarioVariable, 2),
                'especial' => $detalleEspecial,
            ],
        ];
    }

    private function participacion(mixed $modo, mixed $valor, float $base): float
    {
        $numero = max(0, $this->numero($valor));
        return $modo === 'pct' ? $base * $numero / 100 : ($modo === 'monto' ? $numero : 0.0);
    }

    private function numero(mixed $valor): float
    {
        if ($valor === null || $valor === '') return 0.0;
        $texto = preg_replace('/\s+/', '', trim((string) $valor));
        if (str_contains($texto, ',') && str_contains($texto, '.')) {
            $texto = str_replace('.', '', $texto);
            $texto = str_replace(',', '.', $texto);
        } elseif (str_contains($texto, ',')) {
            $texto = str_replace(',', '.', $texto);
        }
        return is_numeric($texto) ? (float) $texto : 0.0;
    }
}
